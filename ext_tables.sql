#
# Processed files the consumer produced itself. Learning ignores them: only
# what a template requested is evidence of what templates request. Without
# this, every learned size would confirm itself with each upload and never
# drop out.
#
CREATE TABLE tx_kohasync_pregenerated (
	processedfile int(11) unsigned DEFAULT '0' NOT NULL,

	UNIQUE KEY processedfile (processedfile)
);

#
# Image variants a request left to the consumer (DeferredImageProcessor): the
# stand-in record in sys_file_processedfile, and each page that showed it, so
# the consumer can flush those pages once the variant is made. A row that
# stays is a variant still missing.
#
CREATE TABLE tx_kohasync_deferred (
	processedfile int(11) unsigned DEFAULT '0' NOT NULL,
	page int(11) unsigned DEFAULT '0' NOT NULL,
	crdate int(11) unsigned DEFAULT '0' NOT NULL,

	UNIQUE KEY standin_page (processedfile, page),
	KEY crdate (crdate)
);
