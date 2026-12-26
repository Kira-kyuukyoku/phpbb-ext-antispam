DC = docker compose run --rm -T --user $(shell id -u):$(shell id -g) php

.PHONY: install update hooks test stan cs cs-fix rector rector-fix deptrac infection quality integration functional zip epv shell

install: hooks
	docker compose build
	$(DC) composer install
	$(DC) sh dev/setup_phpbb.sh

update:
	$(DC) composer update

hooks:
	install -m 755 dev/hooks/pre-commit dev/hooks/commit-msg .git/hooks/

test stan cs cs-fix rector rector-fix deptrac infection quality:
	$(DC) composer $@

integration:
	$(DC) sh -c 'sh dev/setup_phpbb.sh && sh dev/test_integration.sh integration'

functional:
	$(DC) sh -c 'sh dev/setup_phpbb.sh && sh dev/test_integration.sh functional'

zip:
	$(DC) sh dev/build_zip.sh

epv: zip
	$(DC) sh dev/epv.sh

shell:
	docker compose run --rm php bash
