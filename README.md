# Shift-schedule-management-system-for-doctors-s-duty-chedules-built-with-PHP-and-MySQL-.
A web application that allows doctors to sign up for duty shifts, browse schedules, export events to Google Calendar, and exchange shifts with other users. The system is built on a relational database and uses dynamic AJAX-based forms.

Key features:

Login and authorization (PHP sessions, SHA-256 hashing, XSS protection).

Shift registration with availability checks and prevention of duplicate sign-ups.

Dynamic forms (city → hospital → department) implemented with jQuery + AJAX.

Duty schedule displayed using a calendar view connected to the events table.

Export of schedules to CSV compatible with Google Calendar.

Shift exchange system (proposals, status updates, approval/rejection).

Database:
11 relational tables describing doctors, hospitals, departments, shifts, users, and shift exchanges.
Implemented in MySQL.

Technologies:
PHP, MySQL, HTML/CSS, jQuery, AJAX, Bootstrap Calendar.
