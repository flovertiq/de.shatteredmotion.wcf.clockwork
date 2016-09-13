Clockwork for WoltLab Suite Core
================================

*Clockwork for WoltLab Suite Core* is a package for
[WSC](https://github.com/WoltLab/WCF) which provides support for
[Clockwork](https://github.com/itsgoingd/clockwork-chrome), a Chrome extension
for PHP development.

Clockwork extends the Chrome Developer Tools with a new panel providing all
kinds of information useful for debugging and profiling your WSC application,
including information on headers, GET and POST data, cookies, session data,
database queries, routes, visualisation of application runtime and more.

![Example of Clockwork in action](docs/images/promo.png)

Installation
------------

It is recommended to use a prebuild package of _Clockwork for WoltLab Suite
Core_, which can be found under
[releases](https://github.com/ShatteredMotion/de.shatteredmotion.wcf.clockwork/releases).

**Warning**: Only install this package into a development environment and not
in a production system as it may expose sensible data including passwords to
other users!

To use Clockwork, you must activate the debug mode in your application's acp.
Otherwise, the package won't collect data about the current request and won't
send any information to the clockwork chrome extension.

Collected Data
--------------

### Request

General data about the selected request like request headers.

### Timeline

Key events of the lifecycle of a request to your application, including
- time to initialize the framework
- time spend in the controller
- rendering of boxes
- compiling templates

You can push own timeline entries to clockwork:

```php
use wcf\util\ClockworkUtil;

// ...

ClockworkUtil::startEvent('my event', 'description');
// doing some heavy stuff you like to monitor ...
ClockworkUtil::endEvent('my event');
```

### Log

The log tab includes infos about various events of the application lifecycle
like executed cronjobs.

You can push own log entries with all log levels described in
[PSR-3](http://www.php-fig.org/psr/psr-3/) to clockwork:

```php
use wcf\util\ClockworkUtil;

// ...

ClockworkUtil::emergency('Emergency');
ClockworkUtil::alert('Alert');
ClockworkUtil::critical('Critical');
ClockworkUtil::error('Error');
ClockworkUtil::warning('Warning');
ClockworkUtil::notice('Notice');
ClockworkUtil::info('Info');
ClockworkUtil::debug('Debug');
```

### Database

List of all queries made during the selected request. All placeholders are
replaced with their binding.

**Tip**: Copy the query you are interested in and run an `EXPLAIN` statement in
your database management tool (e.g. phpMyAdmin) to obtain further information
why your query is slow, e.g. because no key is being used.

**Note**: Clockwork cannot log queries made during the session initialization.
Therefore, the framework's benchmark function may list up to three additional
queries before the first query listed by clockwork. On the other hand,
clockwork can list queries made during the shutdown process of the framework,
which are not included in the benchmark function. Therefore, the query count
between clockwork and the framework's benchmark function may differ. All
relevant queries of third party packages, however, are fully logged.

### Cookies

List of all cookies which where send by the client with the current request.

### Session

Data which is saved into the session at the end of the request.

### Views

Under the `Views` tab, you can find a list of all templates rendered by the
framework during the selected request, as well as the available template
variables and their values.

**Note**: WoltLab Suite Core uses static includes to inline included templates
on compile-time into the compiled template file. Therefore, the views tab
usually only lists the root template. A list of included templates is available
as part of the meta data in the data field for each template.

Build
-----

Building an installable package from source requires both composer and gulp:

First, run composer to load third party dependencies like the clockwork php
library:

```bash
composer update
```

Then, you need to install gulp and other requirements of the build script:

```bash
npm install
```

Now, you just need to run gulp to build the package:

```bash
gulp
```

This will grab required library files installed by composer, moves them into
the correct place within the source code of the package and creates a package
archive named `de.shatteredmotion.wcf.clockwork.tar` at the root of this
repository.

License
-------

This library is free software; you can redistribute it and/or modify it under
the terms of the GNU Lesser General Public License as published by the Free
Software Foundation; either version 2.1 of the License, or (at your option) any
later version.

This library is distributed in the hope that it will be useful, but WITHOUT ANY
WARRANTY; without even the implied warranty of MERCHANTABILITY or FITNESS FOR A
PARTICULAR PURPOSE. See the GNU Lesser General Public License for more details.

You should have received a copy of the GNU Lesser General Public License along
with this library; if not, write to the Free Software Foundation, Inc.,
59 Temple Place, Suite 330, Boston, MA 02111-1307 USA
