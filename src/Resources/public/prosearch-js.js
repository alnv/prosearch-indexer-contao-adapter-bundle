// ProSearch: marks the page as "JavaScript available" before it is drawn (loaded synchronously in <head>, only for
// modules with the search button). The CSS then keeps the search bar closed from the start, so it does not flash up
// until prosearch-search.js (defer) has run. Without JavaScript the bar stays visible.
document.documentElement.classList.add('ps-js');
