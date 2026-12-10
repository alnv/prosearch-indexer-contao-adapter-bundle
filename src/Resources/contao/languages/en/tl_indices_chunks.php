<?php

// Text passages of a tl_indices record (no back end module; labels for the "show" view and exports)
$GLOBALS['TL_LANG']['tl_indices_chunks']['id'] = ['ID', 'Unique ID of the text passage.'];
$GLOBALS['TL_LANG']['tl_indices_chunks']['pid'] = ['Document', 'ID of the related record in tl_indices.'];
$GLOBALS['TL_LANG']['tl_indices_chunks']['tstamp'] = ['Revision date', 'Date and time the text passage was calculated.'];
$GLOBALS['TL_LANG']['tl_indices_chunks']['sorting'] = ['Position', 'Order in the document (0 = first passage).'];
$GLOBALS['TL_LANG']['tl_indices_chunks']['text'] = ['Text', 'Text of the passage.'];
$GLOBALS['TL_LANG']['tl_indices_chunks']['token_count'] = ['Tokens', 'Number of tokens of the passage (limit: indexing.chunk_size, default 600).'];
$GLOBALS['TL_LANG']['tl_indices_chunks']['start_offset'] = ['Start position', 'Position of the first character in the full text.'];
$GLOBALS['TL_LANG']['tl_indices_chunks']['end_offset'] = ['End position', 'Position after the last character in the full text.'];
$GLOBALS['TL_LANG']['tl_indices_chunks']['hash'] = ['Hash', 'Hash of the passage text.'];
