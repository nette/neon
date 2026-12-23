[NEON](http://ne-on.org): Nette Object Notation
===============================================

> [!WARNING]
> Version 2.4 has not been supported since 2/2019. Please upgrade to the [latest version](https://github.com/nette/neon).

NEON is very similar to YAML.The main difference is that the NEON supports "entities"
(so can be used e.g. to parse phpDoc annotations) and tab characters for indentation.
NEON syntax is a little simpler and the parsing is faster.

It requires PHP version 5.6 and supports PHP up to 8.0.

Example of Neon code:

```
# my web application config

php:
	date.timezone: Europe/Prague
	zlib.output_compression: yes  # use gzip

database:
	driver: mysql
	username: root
	password: beruska92

users:
	- Dave
	- Kryten
	- Rimmer
```

Links:
- [Neon sandbox](http://ne-on.org)
- [Neon for Javascript](https://github.com/matej21/neon-js)
