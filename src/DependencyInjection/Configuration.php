<?php

declare(strict_types=1);

namespace Alnv\ProSearchIndexerContaoAdapterBundle\DependencyInjection;

use Symfony\Component\Config\Definition\Builder\TreeBuilder;
use Symfony\Component\Config\Definition\ConfigurationInterface;

class Configuration implements ConfigurationInterface
{
    public function getConfigTreeBuilder(): TreeBuilder
    {
        $treeBuilder = new TreeBuilder('alnv_pro_search_indexer_contao_adapter');

        $treeBuilder->getRootNode()
            ->children()
                ->arrayNode('proxy')
                    ->addDefaultsIfNotSet()
                    ->info('Connection to the ProSearch proxy (alnv/prosearch-proxy-bundle)')
                    ->children()
                        ->scalarNode('url')->defaultValue('%env(PROSEARCH_PROXY_URL)%')->info('Base URL without /api/v1')->end()
                        ->scalarNode('api_key')->defaultValue('%env(PROSEARCH_PROXY_API_KEY)%')->info('Optional client API key (X-Api-Key)')->end()
                        ->scalarNode('verify_tls')->defaultValue('%env(bool:PROSEARCH_PROXY_VERIFY_TLS)%')->end()
                        ->floatNode('timeout')->defaultValue(30.0)->end()
                        ->scalarNode('search_profile')->defaultValue('prosearch_default')->info('Search profile of the proxy used by the front end search')->end()
                    ->end()
                ->end()
                ->arrayNode('indexing')
                    ->addDefaultsIfNotSet()
                    ->info('Document capture (crawler) and chunking')
                    ->children()
                        ->integerNode('chunk_size')->defaultValue(600)->min(1)->info('Maximum number of tokens per chunk')->end()
                        ->integerNode('chunk_overlap')->defaultValue(60)->min(0)->info('Tokens shared by consecutive chunks')->end()
                        ->integerNode('tokenizer_piece_length')->defaultValue(5)->min(1)->info('Characters per token of the built-in tokenizer (approximation of subword tokenizers)')->end()
                        ->integerNode('max_text_bytes')->defaultValue(1000000)->min(1000)->info('Longer document texts are truncated (OpenSearch highlights at most 1,000,000 characters per field)')->end()
                        ->integerNode('pdf_max_file_size')->defaultValue(5 * 1024 * 1024)->min(1024)->info('PDF files above this size (bytes) are not parsed')->end()
                        ->integerNode('pdf_max_pages')->defaultValue(0)->min(0)->info('Only the first n pages of a PDF are read, 0 = all')->end()
                        ->integerNode('pdf_decode_memory_limit')->defaultValue(64 * 1024 * 1024)->min(0)->info('Memory limit (bytes) for decompressing single PDF streams, 0 = unlimited')->end()
                    ->end()
                ->end()
                ->arrayNode('queue')
                    ->addDefaultsIfNotSet()
                    ->info('Asynchronous transfer of tl_indices to the proxy (cron job / prosearch:index:sync)')
                    ->children()
                        ->scalarNode('cron_enabled')->defaultValue('%env(bool:PROSEARCH_QUEUE_CRON)%')->info('Transfer by cron job; disable on staging copies that share the license (and therefore the index) with production. The commands keep working.')->end()
                        ->integerNode('batch_size')->defaultValue(50)->min(1)->max(1000)->info('Documents claimed per batch')->end()
                        ->integerNode('max_request_bytes')->defaultValue(8 * 1024 * 1024)->min(65536)->info('Maximum size of one bulk request to the proxy (proxy default limit: 10 MB)')->end()
                        ->integerNode('max_attempts')->defaultValue(5)->min(1)->info('Failed transfers of a document before it is marked as failed')->end()
                        ->integerNode('retry_delay')->defaultValue(60)->min(1)->info('Seconds before the first retry, doubled for every further attempt')->end()
                        ->integerNode('max_retry_delay')->defaultValue(3600)->min(1)->info('Upper limit of the retry delay (seconds)')->end()
                        ->integerNode('claim_ttl')->defaultValue(300)->min(30)->info('Seconds a claimed batch is reserved for one worker (crashed workers release it after that)')->end()
                        ->floatNode('cron_time_limit')->defaultValue(20.0)->min(1.0)->info('Seconds the minutely cron job may spend on transfers')->end()
                        ->integerNode('engine_ttl')->defaultValue(86400)->min(60)->info('Seconds before the cached search engine detection is refreshed')->end()
                    ->end()
                ->end()
                ->arrayNode('stats')
                    ->addDefaultsIfNotSet()
                    ->info('Search statistics dashboard')
                    ->children()
                        ->integerNode('log_retention_days')->defaultValue(0)->min(0)->info('Days the search statistics (tl_search_stats_log) are kept, 0 = forever')->end()
                    ->end()
                ->end()
                ->arrayNode('embeddings')
                    ->addDefaultsIfNotSet()
                    ->info('Embeddings of the chunks (bluebot AI Cloud) and hybrid search (BM25 + k-NN). Enabled in the back end ("Zugangsdaten").')
                    ->children()
                        ->scalarNode('api_url')->defaultValue('%env(BLUEBOT_API_URL)%')->info('Base URL of bluebot AI Cloud (without /v1); the back end field overrides it')->end()
                        ->scalarNode('model')->defaultValue('Qwen3-Embedding-8B')->cannotBeEmpty()->end()
                        ->integerNode('dimensions')->defaultValue(1024)->min(32)->max(4096)->info('Default vector size (Matryoshka: 256, 512, 1024, 2048 or 4096); the back end field overrides it')->end()
                        ->integerNode('batch_size')->defaultValue(25)->min(1)->max(25)->info('Texts per embedding request (OVH AI Endpoints accept at most 25)')->end()
                        ->integerNode('max_request_tokens')->defaultValue(30000)->min(1000)->info('Estimated tokens per embedding request; larger batches are split')->end()
                        ->floatNode('timeout_indexing')->defaultValue(30.0)->min(1.0)->end()
                        ->floatNode('timeout_query')->defaultValue(1.5)->min(0.2)->info('Seconds the search waits for the query embedding, then it falls back to BM25')->end()
                        ->integerNode('query_cache_ttl')->defaultValue(86400)->min(0)->info('Seconds a query vector is cached (key: hash of the query, never the text)')->end()
                        ->scalarNode('query_instruction')->defaultValue('Given a web search query, retrieve relevant passages that answer the query')->info('Qwen3 instruction for queries ("Instruct: …\nQuery: …"), documents are embedded without it. Empty = no instruction.')->end()
                        ->scalarNode('verify_tls')->defaultValue('%env(bool:BLUEBOT_VERIFY_TLS)%')->end()
                        ->integerNode('hybrid_k')->defaultValue(50)->min(1)->max(1000)->info('Nearest chunks (k) of the vector part of the hybrid query')->end()
                        ->integerNode('cache_orphan_days')->defaultValue(30)->min(0)->info('Days unused embeddings of removed chunks stay in tl_ps_embedding (they are paid again when the text comes back), 0 = keep')->end()
                        ->scalarNode('secret')->defaultValue('%env(PROSEARCH_SECRET_KEY)%')->info('Key for encrypting the bluebot API keys in the database; empty = derived from kernel.secret')->end()
                        ->scalarNode('terms_url')->defaultValue('')->info('Link to the terms of bluebot AI Cloud (registration form)')->end()
                        ->scalarNode('privacy_url')->defaultValue('')->info('Link to the privacy policy of bluebot AI Cloud (registration form)')->end()
                    ->end()
                ->end()
            ->end()
        ;

        return $treeBuilder;
    }
}