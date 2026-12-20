# TurfGo - Player Part (JISAN AL BANNA)

Amar part player section. Sir er sample mvc1, mvc2, mvc3
er moto kore MVC diye sajaisi. Registration ar booking
form er data PHP diye MySQL database e save hoy. 2 ta
table - players ar bookings. Dui ta tei insert, view,
update, delete kora jay.

## MVC flow ta kemne chole

- index.php theke DashboardIndexController e jay.
- IndexController model theke data ene $_SESSION e rakhe,
  tarpor header Location diye views/ er page e pathay.
  Jemon PlayerListIndexController getAll() diye player
  list ene session e rakhe, view-players.php oita dekhay.
- Form submit hole action controller e jay, jemon
  RegistrationController. Oikhane validation check kori,
  thik thakle model er save() diye database e rakhi.
  Vul thakle error gula $_SESSION e rekhe abar form er
  IndexController e ferot pathai, view te error dekhay.
- models/Player.php ar models/Booking.php te database er
  kaj - getAll, getById, save, update, delete function.
  Sample e JSON chilo, amar ta MySQL diye korsi karon
  database connection lagbe bolsilo. Query te prepared
  statement use korsi, tai SQL injection hobe na.

## Run korar niyom

1. XAMPP theke Apache ar MySQL start korte hobe.
2. Project folder ta htdocs er vitore rakhte hobe.
3. localhost/phpmyadmin khule Import theke
   player/models/database.sql import korle turfgo_db
   database ar players, bookings table toiri hobe.
4. Browser e player/index.php khullei dashboard asbe.
   player/dashboard.html khulleo index.php te niye jabe.

Database connection models/db.php te. Host localhost,
user root, password nai, database turfgo_db.

## Kon folder e ki ache

controllers/ - IndexController gula page kholar age data
session e rakhe. Baki controller gula form er data niye
validation kore model ke bole save/update/delete korte.

models/ - db.php connection, Player.php ar Booking.php
te table er function gula, database.sql table bananor SQL.

views/ - ja dekha jay. Dashboard, form, list, edit,
delete confirm page. Data session theke ney, nije
database e jay na.

## Validation gula

Registration: name e sudhu letter, email format, phone
01 diye suru 11 digit, password kompokkhe 8 character
1 ta boro hater ar 1 ta number, confirm password milte
hobe, sport select korte hobe. JS diyeo check ache,
kintu main check PHP te, js off thakleo vul data jabe na.

Booking: turf select, past date hobe na, end time start
er kompokkhe 1 hour pore, player 10 theke 22 jon, team
name lagbei, payment bKash/Nagad/Cash.

## Mone rakhar moto point

- Password plain save kori nai, password_hash() diye hash.
- Email UNIQUE, tai ek email diye duibar hobe na.
- Edit/delete e WHERE id diye sudhu oi row tai change hoy.
- Delete er age confirm page ashe, vul kore delete jeno na hoy.
