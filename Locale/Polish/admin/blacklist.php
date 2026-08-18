<?php
$locale['BLS_000'] = "Czarna lista";
//Blacklist message
$locale['BLS_010'] = "Email lub Adres IP nie może być pusty.";
$locale['BLS_011'] = "Wpis został dodany.";
$locale['BLS_012'] = "Wpis został zmodyfikowany.";
$locale['BLS_013'] = "Wpis został usunięty.";
$locale['BLS_014'] = "Usunąć ten wpis?";
$locale['BLS_015'] = "Czarna lista jest pusta.";
$locale['BLS_016'] = "Podany Email nie jest prawidłowy.";

$locale['BLS_020'] = "Użytkownicy na czarnej liście";
$locale['BLS_021'] = "Edytuj użytkownika na czarnej liście";
$locale['BLS_022'] = "Dodaj użytkownika na czarnej liście";
$locale['BLS_023'] = "Wyświetlono %d z %d wpisów z czarnej listy.";

$locale['BLS_030'] = "Inforacje czarnej listy";
$locale['BLS_031'] = "Admin";
$locale['BLS_032'] = "Usuń";
$locale['BLS_033'] = "Opcje";
$locale['BLS_034'] = "Zablokowany adres IP";
$locale['BLS_035'] = "Zablokowany adres email";
$locale['BLS_036'] = "Powód blokady";
$locale['BLS_037'] = "Zablokowany użytkownik";
$locale['BLS_038'] = "Zaktualizuj wpis";
$locale['BLS_039'] = "Zaznacz wszystko";

$locale['BLS_MS'] = "Entering an IP address will prevent a user whose IP address matches the entry from visiting this site.
You can enter a full IP, e.g. <em>123.45.67.89.</em>, or a partial IP, e.g. <em>123.45.67</em> or <em>123.45</em>.
Please note: IPv6 addresses are converted to their full length form on this site,
e.g. <em>ABCD:1234:5:6:7:8:9:FF</em> will be shown as <em>ABCD:1234:0005:0006:0007:0008:0009:00FF</em>.
Mixed IP addresses (those contain both IPv6 and IPv4 part) will not be checked for partial match.
<br /><br />
Entering an email address will prevent members from registering using that address.
You can enter a full email address, e.g. <em>foo@bar.com</em>, or an email domain, e.g. <em>bar.com</em>.<br /><br />

% - matches any string.<br /><br />

%.%.%.%@domain.tld bans any address that contains at least 3 dots.<br />
%+%@domain.tld bans any address that contains at least one plus sign.<br />
%@domain.tld bans any address from domain.tld<br />
%.domain.tld bans all sub-domains of domain.tld<br />
%payday% bans any address that contains the word \"payday\" which was very often on sites.<br />
domain.tld is an alias of %@domain.tld to make it compatible with rules defined in v7.<br />"; //do tłumaczenia
