(function () {
    'use strict';

    var token = '';
    var adopted = false;
    var LIVE_DELAY = 500;
    var SUGGEST_DELAY = 300;

    function format(text, values) {
        var i = 0;
        return String(text || '').replace(/%(\d+\$)?s/g, function (match, position) {
            var index = position ? parseInt(position, 10) - 1 : i++;
            return values[index] !== undefined ? values[index] : '';
        });
    }

    function buildBody(data) {
        var body = new URLSearchParams();
        // token first: PHP drops fields beyond max_input_vars from the end
        body.append('REQUEST_TOKEN', token);
        Object.keys(data).forEach(function (key) {
            var value = data[key];
            if (Array.isArray(value)) {
                value.forEach(function (item) {
                    body.append(key + '[]', item);
                });
            } else if (value !== undefined && value !== null) {
                body.append(key, typeof value === 'boolean' ? (value ? '1' : '0') : String(value));
            }
        });
        return body;
    }

    // the REQUEST_TOKEN fields are kept fresh by Contao (request token script for cached pages)
    function currentToken() {
        if (!adopted) {
            var field = document.querySelector('[data-prosearch] input[name="REQUEST_TOKEN"]');
            if (field && field.value) {
                token = field.value;
            }
        }
        return token;
    }

    function adoptToken(value) {
        token = value;
        adopted = true;
        // native form submits (results page) use the fresh token as well
        Array.prototype.forEach.call(document.querySelectorAll('[data-prosearch] input[name="REQUEST_TOKEN"]'), function (field) {
            field.value = value;
        });
    }

    function post(url, data, options, retried) {
        options = options || {};
        currentToken();
        return fetch(url, {
            method: 'POST',
            credentials: 'same-origin',
            cache: 'no-store',
            keepalive: !!options.keepalive,
            signal: options.signal,
            headers: {
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest',
                'X-CSRF-Token': token
            },
            body: buildBody(data)
        }).then(function (response) {
            return response.json().catch(function () {
                return null;
            }).then(function (json) {
                if (json && json.requestToken) {
                    adoptToken(json.requestToken);
                }
                // expired token (e.g. page from the HTTP cache): repeat once with the fresh one
                if (403 === response.status && !retried && json && json.requestToken) {
                    return post(url, data, options, true);
                }
                if (!response.ok || !json) {
                    throw new Error('ProSearch: HTTP ' + response.status);
                }
                return json;
            });
        });
    }

    function ProSearch(root, config) {
        this.root = root;
        this.config = config;
        this.labels = config.labels || {};
        // the form of this instance (the same module can be on the page twice, e.g. header and mobile menu)
        var form = config.formId ? document.getElementById(config.formId) : null;
        this.form = form && (root.contains(form) || !root.querySelector('form')) ? form : root.querySelector('form');
        this.input = this.form ? this.form.querySelector('input[name="keywords"]') : null;
        this.status = root.querySelector('[data-ps-status]');
        this.panel = root.querySelector('[data-ps-panel]');
        this.content = root.querySelector('[data-ps-content]');
        this.listbox = root.querySelector('[data-ps-listbox]');
        this.icon = root.querySelector('[data-ps-icon]');
        this.spinner = root.querySelector('[data-ps-loading]');
        this.toggle = root.querySelector('[data-ps-toggle]');
        this.bar = root.querySelector('[data-ps-bar]');
        this.barClose = root.querySelector('[data-ps-bar-close]');
        this.categories = (config.categories || []).slice();
        this.searchAfter = config.searchAfter || '';
        this.loaded = config.loaded || 0;
        this.total = config.total || 0;
        this.request = null;
        this.answerRequest = null;
        this.functionsRequest = null;
        this.timer = null;
        this.suggestTimer = null;
        this.options = [];
        this.active = -1;
        // per instance: "prosearch_36", a second rendering of the module "prosearch_36_2"
        this.historyKey = 'prosearch_' + (config.idPrefix ? String(config.idPrefix).replace(/^id_search_/, '') : config.module);

        if (!this.form || !this.input) {
            return;
        }

        this.bind();
        this.restore();
    }

    ProSearch.prototype.bind = function () {
        var self = this;

        this.form.addEventListener('submit', function (event) {
            self.onSubmit(event);
        });

        this.input.addEventListener('input', function () {
            self.onInput();
        });

        this.input.addEventListener('keydown', function (event) {
            self.onKeydown(event);
        });

        if (this.content) {
            this.content.addEventListener('click', function (event) {
                var link = event.target.closest('a[href]');
                if (link && self.content.contains(link) && (link.closest('.result-hit') || link.closest('[data-ps-answer]') || link.closest('[data-ps-function]'))) {
                    self.sendStat(link.href);
                }
                // statistics of the data source (signed row id of the request)
                var functionSection = link && link.closest('[data-ps-function-log]');
                if (functionSection && self.config.endpoints.functionsClick) {
                    post(self.config.endpoints.functionsClick, {token: functionSection.getAttribute('data-ps-function-log')}, {keepalive: true}).catch(function () {
                        // statistics must never block the navigation
                    });
                }
            });
        }

        var close = this.root.querySelector('[data-ps-close]');
        if (close) {
            close.addEventListener('click', function () {
                self.closePanel(true);
            });
        }

        if ('panel' === this.config.type && this.panel) {
            // non-modal panel: close it as soon as focus or a click leaves the module
            this.root.addEventListener('focusout', function (event) {
                if (event.relatedTarget && !self.root.contains(event.relatedTarget)) {
                    self.closePanel(false);
                }
            });
            document.addEventListener('pointerdown', function (event) {
                if (!self.root.contains(event.target)) {
                    self.closePanel(false);
                }
            });
            this.root.addEventListener('keydown', function (event) {
                if ('Escape' === event.key && !self.isListOpen() && self.isPanelOpen()) {
                    event.preventDefault();
                    self.closePanel(true);
                }
            });
        }

        if (this.listbox) {
            this.setupCombobox();
        }

        if (this.config.toggle && this.toggle && this.bar) {
            this.setupToggle();
        }
    };

    /* ---------- search button: opens the search bar (inline or as overlay) ---------- */

    ProSearch.prototype.setupToggle = function () {
        var self = this;
        var options = this.config.toggle;
        var overlay = 'overlay' === options.style;

        // without JavaScript the bar simply stays open; the buttons only appear with it
        this.toggle.hidden = false;
        if (this.barClose) {
            this.barClose.hidden = false;
            this.barClose.addEventListener('click', function () {
                self.closeBar(true);
            });
        }

        this.toggle.addEventListener('click', function () {
            if (self.isBarOpen()) {
                self.closeBar(true);
            } else {
                self.openBar();
            }
        });

        // registered after the panel's handler: Escape first closes the list, then the panel, then the bar
        this.root.addEventListener('keydown', function (event) {
            if (!self.isBarOpen()) {
                return;
            }
            if ('Escape' === event.key && !event.defaultPrevented && !self.isListOpen()) {
                event.preventDefault();
                self.closeBar(true);
            } else if ('Tab' === event.key && overlay) {
                self.trapFocus(event);
            }
        });

        if (overlay) {
            // click on the backdrop (outside the inner box)
            this.bar.addEventListener('click', function (event) {
                if (event.target === self.bar) {
                    self.closeBar(true);
                }
            });
        } else if (options.closeOutside) {
            // outside = outside the module or on its dimmed background (::before of the module, target is the module itself).
            // Closes results and bar; the search term stays in the field for the next opening.
            document.addEventListener('pointerdown', function (event) {
                if (self.isBarOpen() && (event.target === self.root || !self.root.contains(event.target))) {
                    self.closeBar(false);
                }
            });
        }

        // after a submitted search (results page) the bar stays open, otherwise it starts closed
        this.setBarOpen(!!options.open);
    };

    ProSearch.prototype.isBarOpen = function () {
        return !!this.bar && this.root.classList.contains('is-open');
    };

    ProSearch.prototype.setBarOpen = function (open) {
        var overlay = 'overlay' === this.config.toggle.style;
        this.root.classList.toggle('is-open', open);
        this.bar.hidden = !open;
        this.toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
        if (overlay) {
            document.body.classList.toggle('ps-search-overlay-open', open);
            this.unclipOverlay(open);
        }
    };

    /*
     * A fixed overlay is positioned relative to an ancestor with filter or backdrop-filter (e.g. a sticky header with
     * a blurred background), so it would be cut to that ancestor. While the overlay is open these ancestors lose the
     * effect (class ps-search-unclip). transform has the same effect but is left alone: removing it moves elements.
     */
    ProSearch.prototype.unclipOverlay = function (open) {
        (this.unclipped || []).forEach(function (element) {
            element.classList.remove('ps-search-unclip');
        });
        this.unclipped = [];
        if (!open || !window.getComputedStyle) {
            return;
        }
        for (var element = this.root.parentElement; element && element !== document.body; element = element.parentElement) {
            var style = window.getComputedStyle(element);
            var backdrop = style.backdropFilter || style.webkitBackdropFilter || 'none';
            if ('none' !== style.filter || 'none' !== backdrop) {
                element.classList.add('ps-search-unclip');
                this.unclipped.push(element);
            }
        }
    };

    ProSearch.prototype.ensureBarOpen = function () {
        if (this.config.toggle && this.toggle && this.bar && !this.isBarOpen()) {
            this.setBarOpen(true);
        }
    };

    ProSearch.prototype.openBar = function () {
        this.setBarOpen(true);
        this.input.focus();
    };

    ProSearch.prototype.closeBar = function (restoreFocus) {
        if (!this.isBarOpen()) {
            return;
        }
        var focusInside = this.bar.contains(document.activeElement);
        this.closeList();
        this.closePanel(false);
        this.setBarOpen(false);
        if (restoreFocus || focusInside) {
            this.toggle.focus();
        }
    };

    ProSearch.prototype.trapFocus = function (event) {
        var focusable = Array.prototype.filter.call(
            this.bar.querySelectorAll('a[href], button, input, select, textarea, [tabindex]:not([tabindex="-1"])'),
            function (element) {
                return !element.disabled && !element.hidden && null !== element.offsetParent;
            }
        );
        if (!focusable.length) {
            return;
        }
        var first = focusable[0];
        var last = focusable[focusable.length - 1];
        if (event.shiftKey && (document.activeElement === first || !this.bar.contains(document.activeElement))) {
            event.preventDefault();
            last.focus();
        } else if (!event.shiftKey && (document.activeElement === last || !this.bar.contains(document.activeElement))) {
            event.preventDefault();
            first.focus();
        }
    };

    /* ---------- form / search ---------- */

    ProSearch.prototype.onSubmit = function (event) {
        var submitter = event.submitter || null;
        var name = submitter ? submitter.getAttribute('name') : '';
        var keywords = this.input.value.trim();

        this.closeList();

        if ('search_after' === name) {
            event.preventDefault();
            this.loadMore();
            return;
        }

        if ('ps_toggle_category' === name) {
            event.preventDefault();
            this.toggleCategory(submitter.value, submitter);
            return;
        }

        if ('didyoumean' === name) {
            event.preventDefault();
            this.input.value = submitter.value;
            this.search({focusInput: true});
            return;
        }

        if (!keywords) {
            event.preventDefault();
            this.input.focus();
            return;
        }

        if (keywords.length < this.config.minLength) {
            event.preventDefault();
            this.announce(this.labels.minLength);
            return;
        }

        if (this.config.nativeSubmit) {
            // POST to the results page (search terms are not part of the URL)
            return;
        }

        event.preventDefault();
        this.search({announceLoading: true});
    };

    ProSearch.prototype.onInput = function () {
        var self = this;
        var keywords = this.input.value.trim();

        if (this.listbox) {
            clearTimeout(this.suggestTimer);
            if (keywords.length < this.config.minLength) {
                this.closeList();
            } else {
                this.suggestTimer = setTimeout(function () {
                    self.suggest(keywords);
                }, SUGGEST_DELAY);
            }
        }

        if (this.config.live) {
            clearTimeout(this.timer);
            if (!keywords) {
                this.abort();
                this.closePanel(false);
                return;
            }
            if (keywords.length < this.config.minLength) {
                return;
            }
            this.timer = setTimeout(function () {
                self.categories = [];
                self.search({});
            }, LIVE_DELAY);
        }
    };

    ProSearch.prototype.abort = function () {
        this.abortResults();
        this.abortAnswer();
        this.abortFunctions();
    };

    ProSearch.prototype.abortResults = function () {
        if (this.request) {
            this.request.abort();
            this.request = null;
        }
    };

    ProSearch.prototype.params = function (merge) {
        return {
            query: this.input.value.trim(),
            module: this.config.module,
            root: this.config.root,
            group: !!this.config.group,
            categories: this.categories,
            source: window.location.origin + window.location.pathname,
            view: true,
            form: this.config.formId,
            id_prefix: this.config.idPrefix,
            heading: this.config.headingLevel,
            loaded: merge ? this.loaded : 0,
            search_after: merge ? this.searchAfter : ''
        };
    };

    ProSearch.prototype.search = function (options) {
        var self = this;
        options = options || {};
        clearTimeout(this.timer);

        if (!this.input.value.trim()) {
            return Promise.resolve();
        }

        this.abort();
        this.request = new AbortController();
        this.setLoading(true);

        if (options.announceLoading) {
            this.announce(this.labels.loading);
        }

        return post(this.config.endpoints.results, this.params(false), {signal: this.request.signal}).then(function (json) {
            self.render(json.view || {}, options);
            // the AI answer is requested afterwards, so it never delays the results
            if (json.results && true === json.results.answer) {
                self.loadAnswer();
            }
            // data sources (function calling) in parallel to the answer
            if (json.results && true === json.results.functions) {
                self.loadFunctions();
            }
        }).catch(function (error) {
            self.onError(error);
        }).then(function () {
            self.setLoading(false);
        });
    };

    ProSearch.prototype.render = function (view, options) {
        var keepCategories = options.keepCategories ? this.content.querySelector('[data-ps-categories]') : null;
        var focusKey = options.focusCategory || null;

        this.content.innerHTML = view.html || '';

        if (keepCategories) {
            // keep the full category list while filtering (counts of the unfiltered search)
            var fresh = this.content.querySelector('[data-ps-categories]');
            var results = this.content.querySelector('[data-ps-results]');
            if (fresh) {
                fresh.replaceWith(keepCategories);
            } else if (results) {
                results.parentNode.insertBefore(keepCategories, results);
            } else {
                this.content.appendChild(keepCategories);
            }
            this.syncCategories();
        }

        this.loaded = view.count || 0;
        this.total = view.total || 0;
        this.searchAfter = view.searchAfter || '';
        this.saveHistory();
        this.openPanel();
        this.announce(view.status || '');

        if (focusKey) {
            var button = this.content.querySelector('[data-ps-category="' + cssEscape(focusKey) + '"]');
            if (button) {
                button.focus();
            }
        } else if (options.focusInput) {
            this.input.focus();
        }
    };

    ProSearch.prototype.loadMore = function () {
        var self = this;
        var button = this.content.querySelector('[data-ps-load-more]');

        if (!this.searchAfter) {
            return;
        }

        this.abortResults();
        this.request = new AbortController();
        this.setLoading(true);
        if (button) {
            button.setAttribute('aria-disabled', 'true');
        }

        post(this.config.endpoints.results, this.params(true), {signal: this.request.signal}).then(function (json) {
            self.merge(json.view || {});
        }).catch(function (error) {
            if (button) {
                button.removeAttribute('aria-disabled');
            }
            self.onError(error);
        }).then(function () {
            self.setLoading(false);
        });
    };

    ProSearch.prototype.merge = function (view) {
        var template = document.createElement('template');
        var results = this.content.querySelector('[data-ps-results]');
        var known = {};
        var added = [];

        template.innerHTML = view.html || '';

        Array.prototype.forEach.call(this.content.querySelectorAll('[data-ps-url]'), function (item) {
            known[item.getAttribute('data-ps-url')] = true;
        });

        Array.prototype.forEach.call(template.content.querySelectorAll('[data-ps-group]'), function (group) {
            var value = group.getAttribute('data-ps-group');
            var existing = results ? results.querySelector('[data-ps-group="' + cssEscape(value) + '"]') : null;
            var list = existing ? existing.querySelector('.result-list') : null;

            Array.prototype.slice.call(group.querySelectorAll('[data-ps-url]')).forEach(function (item) {
                var url = item.getAttribute('data-ps-url');
                if (known[url]) {
                    item.remove();
                    return;
                }
                known[url] = true;
                added.push(item);
                if (list) {
                    list.appendChild(item);
                }
            });

            if (existing) {
                var count = existing.querySelector('.category-count');
                if (count && list) {
                    count.textContent = '(' + list.querySelectorAll('[data-ps-url]').length + ')';
                }
            } else if (results && group.querySelector('[data-ps-url]')) {
                results.appendChild(group);
            }
        });

        var oldMore = this.content.querySelector('[data-ps-more]');
        var newMore = template.content.querySelector('[data-ps-more]');

        this.loaded += added.length;
        this.searchAfter = added.length ? (view.searchAfter || '') : '';

        if (oldMore) {
            if (newMore && added.length) {
                oldMore.replaceWith(newMore);
            } else {
                oldMore.remove();
            }
        }

        this.saveHistory();

        if (added.length) {
            var link = added[0].querySelector('a[href], button, [tabindex]');
            if (link) {
                link.focus();
            }
            this.announce(format(this.labels.moreLoaded, [added.length]));
        } else {
            this.input.focus();
            this.announce(this.labels.noMore);
        }
    };

    ProSearch.prototype.toggleCategory = function (key, button) {
        var index = this.categories.indexOf(key);

        if (-1 === index) {
            this.categories.push(key);
        } else {
            this.categories.splice(index, 1);
        }

        this.syncCategories();
        this.search({keepCategories: true, focusCategory: key || (button && button.value)});
    };

    ProSearch.prototype.syncCategories = function () {
        var self = this;
        Array.prototype.forEach.call(this.content.querySelectorAll('[data-ps-category]'), function (button) {
            var active = -1 !== self.categories.indexOf(button.getAttribute('data-ps-category'));
            button.setAttribute('aria-pressed', active ? 'true' : 'false');
            if (button.parentNode) {
                button.parentNode.classList.toggle('active', active);
            }
        });
    };

    ProSearch.prototype.onError = function (error) {
        if (error && 'AbortError' === error.name) {
            return;
        }
        this.announce(this.labels.error);
        if (window.console) {
            window.console.error(error);
        }
    };

    ProSearch.prototype.setLoading = function (loading) {
        this.loadingResults = loading;
        this.root.classList.toggle('loading_results', loading);
        if (this.content) {
            this.content.setAttribute('aria-busy', loading ? 'true' : 'false');
        }
        this.updateSpinner();
    };

    // the loading icon of the search button also runs while the AI answer is generated
    ProSearch.prototype.updateSpinner = function () {
        var loading = !!this.loadingResults || !!this.answerRequest || !!this.functionsRequest;
        this.root.classList.toggle('loading_answer', !!this.answerRequest);
        this.root.classList.toggle('loading_functions', !!this.functionsRequest);
        if (this.icon && this.spinner) {
            this.icon.hidden = loading;
            this.spinner.hidden = !loading;
        }
    };

    ProSearch.prototype.announce = function (message) {
        var status = this.status;
        if (!status) {
            return;
        }
        // clear first so that the same message is announced again
        status.textContent = '';
        if (message) {
            setTimeout(function () {
                status.textContent = message;
            }, 100);
        }
    };

    ProSearch.prototype.sendStat = function (url) {
        post(this.config.endpoints.click, {
            url: url,
            query: this.input.value.trim(),
            categories: this.categories
        }, {keepalive: true}).catch(function () {
            // statistics must never block the navigation
        });
    };

    /* ---------- data sources (function calling, /prosearch/search/functions) ---------- */

    ProSearch.prototype.abortFunctions = function () {
        if (this.functionsRequest) {
            this.functionsRequest.abort();
            this.functionsRequest = null;
            this.updateSpinner();
        }
    };

    ProSearch.prototype.loadFunctions = function () {
        var self = this;
        var endpoint = this.config.endpoints && this.config.endpoints.functions;

        if (!endpoint || !this.content) {
            return;
        }

        this.abortFunctions();
        var controller = this.functionsRequest = new AbortController();
        var params = this.params(false);
        delete params.view;
        this.updateSpinner();

        var done = function () {
            if (self.functionsRequest === controller) {
                self.functionsRequest = null;
                self.updateSpinner();
            }
        };

        post(endpoint, params, {signal: controller.signal}).then(function (json) {
            if (controller.signal.aborted || !json.result || !json.view || !json.view.html) {
                return;
            }

            var template = document.createElement('template');
            template.innerHTML = json.view.html;
            var section = template.content.firstElementChild;

            if (!section) {
                return;
            }

            // below the AI answer, above categories and results
            var answer = self.content.querySelector('[data-ps-answer]');
            var anchor = self.content.querySelector('[data-ps-categories]') || self.content.querySelector('[data-ps-results]');
            if (answer) {
                answer.parentNode.insertBefore(section, answer.nextSibling);
            } else if (anchor && anchor.parentNode) {
                anchor.parentNode.insertBefore(section, anchor);
            } else {
                self.content.insertBefore(section, self.content.firstChild);
            }

            self.announce(format(self.labels.functionsReady, [json.result.heading || '']));
        }).catch(function (error) {
            // optional section: never an error message
            if (error && 'AbortError' !== error.name && window.console) {
                window.console.warn(error);
            }
        }).then(done);
    };

    /* ---------- AI answer (server-sent events of /prosearch/search/answer) ---------- */

    ProSearch.prototype.abortAnswer = function () {
        if (this.answerRequest) {
            this.answerRequest.abort();
            this.answerRequest = null;
            this.updateSpinner();
        }
    };

    ProSearch.prototype.loadAnswer = function () {
        var self = this;
        var endpoint = this.config.endpoints && this.config.endpoints.answer;

        if (!endpoint || !this.content || !window.ReadableStream || !window.TextDecoder) {
            return;
        }

        this.abortAnswer();
        var controller = this.answerRequest = new AbortController();
        var box = this.createAnswerBox();
        this.updateSpinner();
        var state = {text: '', sources: [], citations: null, done: false};
        var params = this.params(false);
        delete params.view;

        var finish = function (show) {
            if (self.answerRequest === controller) {
                self.answerRequest = null;
                self.updateSpinner();
            }
            if (!show) {
                box.remove();
                return;
            }
            state.done = true;
            state.pending = false;
            // final render without repair: identical to rendering the complete Markdown
            self.renderAnswer(box, state);
            self.renderFeedback(box, state.feedback);
            box.removeAttribute('aria-busy');
            self.announce(self.labels.answerReady);
        };

        var request = function (retried) {
            currentToken();
            return fetch(endpoint, {
                method: 'POST',
                credentials: 'same-origin',
                cache: 'no-store',
                signal: controller.signal,
                headers: {
                    'Accept': 'text/event-stream',
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-Token': token
                },
                body: buildBody(params)
            }).then(function (response) {
                var type = response.headers.get('Content-Type') || '';

                // JSON: answer not possible (disabled, rate limit) or expired request token
                if (-1 === type.indexOf('text/event-stream') || !response.body) {
                    return response.json().catch(function () {
                        return null;
                    }).then(function (json) {
                        if (json && json.requestToken) {
                            adoptToken(json.requestToken);
                        }
                        if (403 === response.status && !retried && json && json.requestToken) {
                            return request(true);
                        }
                        finish(false);
                    });
                }

                return self.readAnswerStream(response.body.getReader(), function (event, data) {
                    if ('sources' === event) {
                        state.sources = data.sources || [];
                    } else if ('delta' === event) {
                        state.text += normalizeSpaces(data.text || '');
                        self.scheduleAnswer(box, state);
                    } else if ('done' === event) {
                        state.citations = data.citations || [];
                        state.feedback = data.feedback || null;
                        if (data.requestToken) {
                            adoptToken(data.requestToken);
                        }
                        finish(true);
                    } else if ('none' === event) {
                        if (data.requestToken) {
                            adoptToken(data.requestToken);
                        }
                        finish(false);
                    }
                }).then(function () {
                    // stream ended without "done" (connection lost)
                    if (!state.done && box.isConnected) {
                        finish(!!state.text);
                    }
                });
            });
        };

        request(false).catch(function (error) {
            if (self.answerRequest === controller) {
                self.answerRequest = null;
                self.updateSpinner();
            }
            // aborted (new search, cleared input, closed panel) or failed: no half answer stays visible
            if (!state.done) {
                box.remove();
            }
            if (error && 'AbortError' !== error.name) {
                if (window.console) {
                    window.console.warn(error);
                }
            }
        });
    };

    ProSearch.prototype.readAnswerStream = function (reader, onEvent) {
        var decoder = new TextDecoder();
        var buffer = '';

        var dispatch = function (block) {
            var event = 'message';
            var data = '';
            block.split(/\r?\n/).forEach(function (line) {
                if (0 === line.indexOf('event:')) {
                    event = line.slice(6).trim();
                } else if (0 === line.indexOf('data:')) {
                    data += line.slice(5).replace(/^ /, '');
                }
            });
            if (data) {
                try {
                    onEvent(event, JSON.parse(data));
                } catch (e) {
                    // ignore broken events
                }
            }
        };

        var pump = function () {
            return reader.read().then(function (result) {
                if (result.done) {
                    if (buffer.trim()) {
                        dispatch(buffer);
                    }
                    return;
                }
                buffer += decoder.decode(result.value, {stream: true});
                var match;
                while ((match = /\r?\n\r?\n/.exec(buffer))) {
                    dispatch(buffer.slice(0, match.index));
                    buffer = buffer.slice(match.index + match[0].length);
                }
                return pump();
            });
        };

        return pump();
    };

    ProSearch.prototype.createAnswerBox = function () {
        var labels = this.labels;
        var id = this.config.idPrefix + '_answer';
        var box = document.createElement('section');
        box.className = 'ps-search__answer';
        box.setAttribute('data-ps-answer', '');
        box.setAttribute('aria-labelledby', id + '_heading');
        box.setAttribute('aria-busy', 'true');
        if (this.spinner && this.spinner.src) {
            // same loading icon as the search button (configurable in the language files)
            box.style.setProperty('--ps-answer-loading-icon', 'url("' + this.spinner.src.replace(/["\\]/g, '\\$&') + '")');
        }

        var heading = document.createElement('p');
        heading.className = 'ps-search__answer-heading';
        heading.id = id + '_heading';
        heading.textContent = labels.answerHeading || 'AI answer';

        var text = document.createElement('div');
        text.className = 'ps-search__answer-text';
        text.setAttribute('data-ps-answer-text', '');

        var loading = document.createElement('p');
        loading.className = 'ps-search__answer-loading';
        loading.textContent = labels.answerLoading || 'Generating answer …';
        text.appendChild(loading);

        var notice = document.createElement('p');
        notice.className = 'ps-search__answer-notice';
        notice.textContent = labels.answerNotice || '';

        box.appendChild(heading);
        box.appendChild(text);
        box.appendChild(notice);

        var anchor = this.content.querySelector('[data-ps-categories]') || this.content.querySelector('[data-ps-results]');
        if (anchor && anchor.parentNode) {
            anchor.parentNode.insertBefore(box, anchor);
        } else {
            this.content.insertBefore(box, this.content.firstChild);
        }

        return box;
    };

    // at most one render per frame while fragments arrive (rAF pauses in background tabs: timeout fallback)
    ProSearch.prototype.scheduleAnswer = function (box, state) {
        var self = this;
        if (state.pending) {
            return;
        }
        state.pending = true;
        var run = function () {
            if (!state.pending) {
                return;
            }
            state.pending = false;
            if (!state.done && box.isConnected) {
                self.renderAnswer(box, state);
            }
        };
        if (window.requestAnimationFrame) {
            window.requestAnimationFrame(run);
        }
        setTimeout(run, 150);
    };

    ProSearch.prototype.renderAnswer = function (box, state) {
        var text = box.querySelector('[data-ps-answer-text]');
        var byNumber = {};

        state.sources.forEach(function (source) {
            byNumber[source.number] = source;
        });

        var markdown = window.ProSearchMarkdown;

        if (markdown) {
            // while streaming: repair() closes unfinished Markdown, a half-typed citation ("[1", "[1, ") waits
            var raw = state.done ? state.text : state.text.replace(/[\[【［]\s*\d*(?:†[^\]】］\n]*)?(?:\s*[,，、]\s*\d*(?:†[^\]】］\n]*)?)*$/, '');
            var template = document.createElement('template');
            template.innerHTML = markdown.render(raw.trim(), {streaming: !state.done});
            linkCitations(template.content, byNumber);
            // patch the DOM instead of replacing it: no flicker, text selection and focus survive
            markdown.morph(text, template.innerHTML);
        } else {
            text.innerHTML = '';
            state.text.trim().split(/\n\s*\n/).forEach(function (paragraph) {
                if (!paragraph.trim()) {
                    return;
                }
                var p = document.createElement('p');
                appendCited(p, paragraph.trim(), byNumber);
                text.appendChild(p);
            });
        }

        var old = box.querySelector('[data-ps-answer-sources]');
        if (old) {
            old.remove();
        }

        if (!state.done || !state.sources.length) {
            return;
        }

        var cited = state.citations && state.citations.length ? state.sources.filter(function (source) {
            return -1 !== state.citations.indexOf(source.number);
        }) : state.sources;

        var wrapper = document.createElement('div');
        wrapper.className = 'ps-search__answer-sources';
        wrapper.setAttribute('data-ps-answer-sources', '');

        var label = document.createElement('p');
        label.className = 'ps-search__answer-sources-label';
        label.id = box.getAttribute('aria-labelledby').replace(/_heading$/, '_sources');
        label.textContent = this.labels.answerSources || 'Sources';

        var list = document.createElement('ol');
        list.setAttribute('aria-labelledby', label.id);
        cited.forEach(function (source) {
            var item = document.createElement('li');
            item.value = source.number;
            var link = document.createElement('a');
            link.href = safeUrl(source.url);
            link.textContent = source.title || source.url;
            item.appendChild(link);
            list.appendChild(item);
        });

        wrapper.appendChild(label);
        wrapper.appendChild(list);
        box.insertBefore(wrapper, box.querySelector('.ps-search__answer-notice'));
    };

    function safeUrl(url) {
        try {
            var parsed = new URL(String(url || ''), window.location.href);
            return 'http:' === parsed.protocol || 'https:' === parsed.protocol ? parsed.href : '#';
        } catch (e) {
            return '#';
        }
    }

    ProSearch.prototype.renderFeedback = function (box, feedback) {
        var self = this;
        var endpoint = this.config.endpoints && this.config.endpoints.answerFeedback;
        var labels = this.labels;

        if (!endpoint || !feedback) {
            return;
        }

        var wrapper = document.createElement('div');
        wrapper.className = 'ps-search__answer-feedback';
        var question = document.createElement('span');
        question.className = 'ps-search__answer-feedback-label';
        question.id = box.getAttribute('aria-labelledby').replace(/_heading$/, '_feedback');
        question.textContent = labels.answerFeedback || 'Was this answer helpful?';
        var group = document.createElement('span');
        group.setAttribute('role', 'group');
        group.setAttribute('aria-labelledby', question.id);
        var thanks = document.createElement('span');
        thanks.className = 'ps-search__answer-feedback-thanks';
        thanks.setAttribute('role', 'status');

        var buttons = [[1, '\uD83D\uDC4D', labels.answerUp || 'Yes, helpful'], [-1, '\uD83D\uDC4E', labels.answerDown || 'No, not helpful']].map(function (entry) {
            var button = document.createElement('button');
            button.type = 'button';
            button.className = 'ps-search__answer-rate ps-search__answer-rate--' + (entry[0] > 0 ? 'up' : 'down');
            button.setAttribute('aria-pressed', 'false');
            button.setAttribute('aria-label', entry[2]);
            button.title = entry[2];
            button.textContent = entry[1];
            button.addEventListener('click', function () {
                // a second click on the pressed button withdraws the rating
                var rating = 'true' === button.getAttribute('aria-pressed') ? 0 : entry[0];
                buttons.forEach(function (other) {
                    other.disabled = true;
                });
                post(endpoint, {feedback: feedback, rating: rating}).then(function () {
                    buttons.forEach(function (other) {
                        other.setAttribute('aria-pressed', other === button && 0 !== rating ? 'true' : 'false');
                    });
                    thanks.textContent = 0 !== rating ? (labels.answerThanks || 'Thank you for your feedback.') : '';
                }).catch(function () {
                    // the rating is optional: no error message
                }).then(function () {
                    buttons.forEach(function (other) {
                        other.disabled = false;
                    });
                });
            });
            group.appendChild(button);
            return button;
        });

        wrapper.appendChild(question);
        wrapper.appendChild(group);
        wrapper.appendChild(thanks);
        box.insertBefore(wrapper, box.querySelector('.ps-search__answer-notice'));
    };

    // the model writes narrow no-break spaces (U+202F, e.g. "18 Uhr"), which many web fonts render
    // without width ("ManuelWirth"): no-break ones become a normal no-break space, thin ones a space
    function normalizeSpaces(text) {
        return String(text).replace(/[\u202F\u2007]/g, '\u00A0').replace(/[\u2009\u200A]/g, ' ');
    }

    // [n] citations in the rendered Markdown as links to the sources (not inside links or code)
    function linkCitations(root, byNumber) {
        var walker = document.createTreeWalker(root, NodeFilter.SHOW_TEXT, null);
        var nodes = [];
        var node;
        while ((node = walker.nextNode())) {
            if (/[\[【［]\s*\d/.test(node.nodeValue) && !(node.parentNode && node.parentNode.closest && node.parentNode.closest('a, code, pre'))) {
                nodes.push(node);
            }
        }
        nodes.forEach(function (textNode) {
            var holder = document.createElement('span');
            appendCited(holder, textNode.nodeValue, byNumber, true);
            var fragment = document.createDocumentFragment();
            while (holder.firstChild) {
                fragment.appendChild(holder.firstChild);
            }
            textNode.parentNode.replaceChild(fragment, textNode);
        });
    }

    // text with [n] citations as links to the sources (text nodes only, never HTML of the model); some models write
    // 【n】, ［n］ or 【n†L1-L9】 (file search) instead, the whitespace before a citation is dropped
    function appendCited(element, text, byNumber, plain) {
        var pattern = /\s*[\[【［]\s*(\d+(?:†[^\]】］,，、\n]*)?(?:\s*[,，、]\s*\d+(?:†[^\]】］,，、\n]*)?)*)\s*[\]】］]/g;
        var last = 0;
        var match;
        var lines = function (value) {
            if (plain) {
                element.appendChild(document.createTextNode(value));
                return;
            }
            value.split(/\n/).forEach(function (line, i) {
                if (i) {
                    element.appendChild(document.createElement('br'));
                }
                element.appendChild(document.createTextNode(line));
            });
        };

        while ((match = pattern.exec(text))) {
            lines(text.slice(last, match.index));
            match[1].split(/\s*[,，、]\s*/).forEach(function (number) {
                var source = byNumber[parseInt(number, 10)];
                if (!source) {
                    return;
                }
                var link = document.createElement('a');
                link.className = 'ps-search__answer-cite';
                link.href = safeUrl(source.url);
                link.textContent = '[' + source.number + ']';
                link.title = source.title || source.url;
                element.appendChild(link);
            });
            last = match.index + match[0].length;
        }
        lines(text.slice(last));
    }

    /* ---------- panel ---------- */

    ProSearch.prototype.isPanelOpen = function () {
        return !!this.panel && !this.panel.hidden;
    };

    ProSearch.prototype.openPanel = function () {
        if (!this.panel) {
            return;
        }
        this.panel.hidden = false;
        // results never appear behind a closed search bar (dimmed page without results)
        this.ensureBarOpen();
        if ('panel' === this.config.type) {
            this.root.classList.add('results_open');
            document.body.classList.add('search-panel-open');
        }
    };

    ProSearch.prototype.closePanel = function (restoreFocus) {
        if ('panel' !== this.config.type || !this.isPanelOpen()) {
            return;
        }
        var focusInside = this.panel.contains(document.activeElement);
        this.abort();
        this.panel.hidden = true;
        this.root.classList.remove('results_open');
        document.body.classList.remove('search-panel-open');
        if (restoreFocus || focusInside) {
            this.input.focus();
        }
    };

    /* ---------- history (search terms are kept in history.state, never in the URL) ---------- */

    ProSearch.prototype.saveHistory = function () {
        if (!window.history || !window.history.replaceState) {
            return;
        }
        var state = window.history.state && 'object' === typeof window.history.state ? Object.assign({}, window.history.state) : {};
        state[this.historyKey] = {keywords: this.input.value.trim(), categories: this.categories};
        try {
            // also turns a POST result page into a GET entry: reload/back do not ask to resubmit the form
            window.history.replaceState(state, '', window.location.href);
        } catch (e) {
            // ignore (e.g. sandboxed frames)
        }
    };

    ProSearch.prototype.restore = function () {
        var hasResults = this.content && this.content.querySelector('[data-ps-results]');

        if (hasResults) {
            this.saveHistory();
            this.syncCategories();
            if (this.isPanelOpen()) {
                document.body.classList.add('search-panel-open');
            }
            return;
        }

        var state = window.history.state && window.history.state[this.historyKey];

        if (state && state.keywords && this.content) {
            // search button: the restored search (reload, back) is shown in the open bar
            this.ensureBarOpen();
            this.input.value = state.keywords;
            this.categories = Array.isArray(state.categories) ? state.categories : [];
            this.search({});
        }
    };

    /* ---------- combobox (WAI-ARIA APG "combobox with listbox popup") ---------- */

    ProSearch.prototype.setupCombobox = function () {
        var self = this;
        var input = this.input;

        input.setAttribute('role', 'combobox');
        input.setAttribute('aria-autocomplete', 'list');
        input.setAttribute('aria-expanded', 'false');
        input.setAttribute('aria-controls', this.listbox.id);

        this.listbox.addEventListener('mousedown', function (event) {
            // keep the focus in the input
            event.preventDefault();
        });

        this.listbox.addEventListener('click', function (event) {
            var option = event.target.closest('[role="option"]');
            if (option) {
                self.select(parseInt(option.getAttribute('data-index'), 10));
            }
        });

        input.addEventListener('blur', function () {
            setTimeout(function () {
                if (document.activeElement !== input) {
                    self.closeList();
                }
            }, 150);
        });
    };

    ProSearch.prototype.isListOpen = function () {
        return !!this.listbox && !this.listbox.hidden;
    };

    ProSearch.prototype.suggest = function (keywords) {
        var self = this;
        var terms = 'terms' === this.config.suggest;
        var url = terms ? this.config.endpoints.autocomplete : this.config.endpoints.results;

        if (this.suggestRequest) {
            this.suggestRequest.abort();
        }
        this.suggestRequest = new AbortController();

        post(url, {
            query: keywords,
            module: this.config.module,
            root: this.config.root,
            categories: this.categories,
            group: false,
            source: window.location.origin + window.location.pathname
        }, {signal: this.suggestRequest.signal}).then(function (json) {
            if (self.input.value.trim() !== keywords) {
                return;
            }
            var hits = (json.results && Array.isArray(json.results.hits)) ? json.results.hits : [];
            var items = [];
            hits.forEach(function (hit) {
                if (terms && hit.term) {
                    items.push({label: hit.term, value: hit.term});
                } else if (!terms && hit.title) {
                    items.push({label: textOf(hit.title), url: hit.usedUrl || hit.url});
                }
            });
            self.renderOptions(items.slice(0, 10));
        }).catch(function (error) {
            if (!error || 'AbortError' !== error.name) {
                self.closeList();
            }
        });
    };

    ProSearch.prototype.renderOptions = function (items) {
        var self = this;
        var fragment = document.createDocumentFragment();

        this.options = items;
        this.active = -1;
        this.input.removeAttribute('aria-activedescendant');

        items.forEach(function (item, index) {
            var option = document.createElement('li');
            option.id = self.listbox.id + '_option_' + index;
            option.className = 'ps-combobox__option';
            option.setAttribute('role', 'option');
            option.setAttribute('aria-selected', 'false');
            option.setAttribute('data-index', String(index));
            option.textContent = item.label;
            fragment.appendChild(option);
        });

        this.listbox.replaceChildren(fragment);

        if (!items.length) {
            this.closeList();
            this.announce(this.labels.noSuggestions);
            return;
        }

        this.listbox.hidden = false;
        this.input.setAttribute('aria-expanded', 'true');
        this.announce(1 === items.length ? this.labels.suggestionsOne : format(this.labels.suggestions, [items.length]));
    };

    ProSearch.prototype.closeList = function () {
        if (!this.listbox) {
            return;
        }
        this.listbox.hidden = true;
        this.active = -1;
        this.input.setAttribute('aria-expanded', 'false');
        this.input.removeAttribute('aria-activedescendant');
    };

    ProSearch.prototype.activate = function (index) {
        var options = this.listbox.querySelectorAll('[role="option"]');
        if (!options.length) {
            return;
        }
        index = (index + options.length) % options.length;
        Array.prototype.forEach.call(options, function (option, i) {
            var selected = i === index;
            option.setAttribute('aria-selected', selected ? 'true' : 'false');
            option.classList.toggle('is-active', selected);
        });
        this.active = index;
        this.input.setAttribute('aria-activedescendant', options[index].id);
        if (options[index].scrollIntoView) {
            options[index].scrollIntoView({block: 'nearest'});
        }
    };

    ProSearch.prototype.select = function (index) {
        var item = this.options[index];
        if (!item) {
            return;
        }
        this.closeList();

        if (item.url) {
            // "advanced" suggestions are results: open the page
            this.sendStat(item.url);
            window.location.href = item.url;
            return;
        }

        this.input.value = item.value;
        if (this.form.requestSubmit) {
            this.form.requestSubmit();
        } else {
            this.form.submit();
        }
    };

    ProSearch.prototype.onKeydown = function (event) {
        if (!this.listbox) {
            return;
        }

        switch (event.key) {
            case 'ArrowDown':
                if (!this.options.length) {
                    return;
                }
                event.preventDefault();
                if (!this.isListOpen()) {
                    this.listbox.hidden = false;
                    this.input.setAttribute('aria-expanded', 'true');
                    this.activate(0);
                } else {
                    this.activate(this.active + 1);
                }
                break;
            case 'ArrowUp':
                if (!this.isListOpen()) {
                    return;
                }
                event.preventDefault();
                this.activate(this.active - 1);
                break;
            case 'Enter':
                if (this.isListOpen() && this.active > -1) {
                    event.preventDefault();
                    this.select(this.active);
                }
                break;
            case 'Escape':
                if (this.isListOpen()) {
                    event.preventDefault();
                    event.stopPropagation();
                    this.closeList();
                }
                break;
            case 'Tab':
                this.closeList();
                break;
        }
    };

    /* ---------- helpers ---------- */

    function cssEscape(value) {
        return window.CSS && window.CSS.escape ? window.CSS.escape(value) : String(value).replace(/["\\]/g, '\\$&');
    }

    function textOf(html) {
        var template = document.createElement('template');
        template.innerHTML = String(html);
        return (template.content.textContent || '').replace(/\s+/g, ' ').trim();
    }

    function init() {
        Array.prototype.forEach.call(document.querySelectorAll('[data-prosearch]'), function (root) {
            if (root.prosearch) {
                return;
            }
            var config;
            try {
                config = JSON.parse(root.getAttribute('data-prosearch'));
            } catch (e) {
                return;
            }
            if (!token && config.requestToken) {
                token = config.requestToken;
            }
            root.prosearch = new ProSearch(root, config);
        });
    }

    window.ProSearch = {init: init};

    if ('loading' === document.readyState) {
        document.addEventListener('DOMContentLoaded', init);
    } else {
        init();
    }
})();
