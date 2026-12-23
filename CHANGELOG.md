activityReport 3.10 - 2026.12.23
===========================================================
* [security] Do not log the password tried on a protected entry, and remove those already saved (#3)
* [docs] User guide: status column, French labels, new screenshot of the log (#4)

activityReport 3.9.1 - 2026.11.23
===========================================================
* [new] Activity log for an AI assistant connected with ClaudetteMcp (list_activity)
* [new] Family of the ClaudetteMcp tools, for the keys limited to some families

activityReport 3.9 - 2026.11.22
===========================================================
* Fix list titles conflicting with other plugins translations
* [compat] Use adminFiltersListsV3 behavior, require Dotclear 2.40

activityReport 3.8 - 2026.11.14
===========================================================
* Fix comment update message, entries and 404 URLs
* Fix activity dates (stored in UTC) in lists, feeds and reports
* Fix config page layout and report sending notice
* Fix columns preferences and translations
* Add a user guide in French, with screenshots
* Add admin help in English and French, one block per page

activityReport 3.7 - 2026.11.09
===========================================================
* Add Claude to contributors
* Fix compatibility with Dotclear 2.40

activityReport 3.6 - 2026.11.04
===========================================================
* Fix Dotclear 2.39 compatibility and code review (phpstan max)

activityReport 3.5 - 2026.08.12
===========================================================
* Bump Dotclear from 2.36 to 2.39 (url type, metarecord methods)

activityReport 3.4.2 - 2025.03.02
===========================================================
* Require Dotclear 2.28
* Require PHP 8.1
* Fix repository URLs

activityReport 3.4.1 - 2023.10.24
===========================================================
* Require Dotclear 2.28
* Require PHP 8.1
* Code review

activityReport 3.4 - 2023.10.18
===========================================================
* Require Dotclear 2.28
* Require PHP 8.1
* Upgrade to Dotclear 2.28
* Use namespace to load modules activities

activityReport 3.3 - 2023.08.17
===========================================================
* Require Dotclear 2.27
* Require PHP 8.1
* Upgrade to Dotclear 2.27 stable
* Move third party repository
* Use Dotclear style for CHANGELOG

activityReport 3.2 - 2023.05.13
===========================================================
* require Dotclear 2.26
* require php 8.1
* add php_min to define.php
* fix uncomplete messages
* fix unknow params
* fix dashboard activity
* fix translation
* various type hint fix

activityReport 3.1 - 2023.04.23
===========================================================
* require Dotclear 2.26
* require php 8.1
* use latest dotclear namespace (database)

activityReport 3.0 - 2023.04.20
===========================================================
* require Dotclear 2.26
* require php 8.1
* use new SVG icon
* use namespace
* use Dotclear filter and list
* remove superadmin report
* remove settings db table
* change activity table structure
* reset settings and activities.
* various fix

activityReport 2.1 - 2022.12.20
===========================================================
* use abstract plugin name
* fix install
* fix permissions
* fix tables names
* fix autoload
* fix translation
* fix force report
* fix freeze on lock fail

activityReport 2.0 - 2022.11.20
===========================================================
* fix compatibility with Dotclear 2.24 (required)
* use new constant ACTIVTY_REPORT_V2 to not break old install

activityReport 1.1 - 2021.09.03
===========================================================
* fix Dotclear 2.19 compatibility
* fix pages design
* fix dashboard design
* move dashboard settings to user pref
* move settings to plugin config
* clean up code
* update translation
* update license

activityReport 1.0.1 - 2010.06.08
===========================================================
* Fixed (again) simultaneous report

activityReport 1.0 - 2010.06.06
===========================================================
* Switched to DC 2.2
* Fixed simultaneous report (used php flock)
* Added some stuff to admin interface

activityReport 0.9 - 2010.01.29
===========================================================
* Fixed timezone on mail report
* Added option to fix bug on big logs

activityReport 0.8 - 2010.01.12
===========================================================
* Added support of _uninstall.php file
* Added support of html or plain text email
* Added support of plugin contribute

activityReport 0.7.1 - 20091220
===========================================================
* Fixed spam loop

activityReport 0.7 - 20091219
===========================================================
* Added message for attempt on protected post

activityReport 0.6.2 - 2009.12.08
===========================================================
* Added extra messages
* Fixed bugs with uninstalled plugins
* Fixed typo

activityReport 0.6.1 - 2009.11.11
===========================================================
* Fixed bug with dashboard items.

activityReport 0.6 - 2009.11.08
===========================================================
* Fixed date display (closes #340)
* Fixed RSS 'protection' (closes #339)
* Added blog name to mail subject

activityReport 0.5 - 2009.10.26
===========================================================
* Changed priority to -1000000 in order to work ?!
* Used a constant to see if activityReport plugin is on
* Fixed typo

activityReport 0.4 - 2009.10.19
===========================================================
* Fixed fatal error on plugin update

activityReport 0.3 - 2009.0.927
===========================================================
* Added atom/rss2 feeds
* Moved some class

activityReport 0.2 - 2009.09.15
===========================================================
* First public release
