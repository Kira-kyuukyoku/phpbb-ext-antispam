DC = docker compose run --rm -T --user $(shell id -u):$(shell id -g) php

.PHONY: install update hooks test stan cs cs-fix rector rector-fix deptrac infection quality shell

install: hooks
	docker compose build
	$(DC) composer install

update:
	$(DC) composer update

hooks:
	install -m 755 dev/hooks/pre-commit dev/hooks/commit-msg .git/hooks/

test stan cs cs-fix rector rector-fix deptrac infection quality:
	$(DC) composer $@

shell:
	docker compose run --rm php bash
