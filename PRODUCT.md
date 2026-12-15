# Product

<!-- impeccable:product-schema 1 -->

## Platform

web

## Stack
Laravel (PHP 8.5) with Blade templates and hand-written CSS; no frontend framework. SQLite for storage. Chosen by the user.

## Users
Two audiences, both working in Spanish. **Administradores**: staff of the Tenkaichi Budōkai who register fighters, schedule bouts, run the arena desk on tournament day, and record results. They are in a hurry, often on a laptop at a table beside the ring, sometimes on a phone. **Espectadores**: registered users who only consult the fighter roster and the fight schedule. The brief's reader is a course instructor evaluating a functional, well-built Laravel application.

## Product Purpose
Run one martial-arts tournament end to end: register fighters, publish the bout card with date, time, arena and round, and record each result so the winner is unambiguous. Success is an organizer who can set up a tournament and record an outcome in seconds without reading instructions, and a spectator who instantly sees what is next and what already happened.

## Positioning
The system treats the tournament as a *published fight card* rather than an admin CRUD demo: bouts are numbered, statuses are stamped, and results are attached to the bout they belong to. The winner can only ever be one of the two registered contenders, and cancelled bouts accept no result — the data model enforces the story the official uses.

## Operating Context
A single-elimination style tournament administered by one or more admins. Fighters exist independently of user accounts: a registered user administers, a fighter competes. Fighters carry name, alias, universe/planet, race, age, combat category, experience level and active/inactive state. Bouts carry two fighters, date, time, arena, round and a status of programado, en curso, finalizado or cancelado. Results carry the winner, victory type (rendición, nocaut, decisión del juez), duration in minutes, observations, and close the bout. Data is seeded with Dragon Ball fighters and bouts so the system can be demonstrated immediately.

## Capabilities and Constraints
- Registration, login, logout; admin-only routes and actions protected by policy; spectators read only.
- Full CRUD for fighters; create/edit/delete and active/inactive state.
- Create, consult and edit bouts; consult upcoming vs. concluded.
- Record a result per bout: winner must be a contender; no result on a cancelled bout; a finished bout keeps its result visible.
- Server-side validation plus client-side field validation with clear Spanish messages; confirmation/error feedback after every operation.
- SQLite database, migrations, seeders, Laravel policies, Eloquent relationships.
- No JavaScript framework, no CSS framework, no animated showpieces. Vanilla JS only for field-level validation niceties and small confirmations.
- Deliverables: README with install/run instructions, entity-relationship diagram, module screenshots.

## Brand Commitments
Dragon Ball universe as the subject and vocabulary (Tenkaichi Budōkai, ki, warriors). Spanish-language interface. The user explicitly asked for a design that does not look "AI-generated": avoid the generic dashboard-of-rounded-cards-and-purple-gradient look.

## Evidence on Hand
The project brief (Proyecto Dragon Ball.pdf): functional requirements, suggested data model and deliverables. No real tournament data, logos or official artwork exists; seeded fighters and bouts are synthetic demonstration content clearly derived from the brief's examples.

## Product Principles
1. The bout is the unit of the product: every screen answers "who fights whom, when, where, and what happened".
2. An official's tool, not a fan site: speed and certainty on tournament day outrank decoration.
3. The rules of the tournament are visible in the interface: invalid outcomes are prevented, not just rejected after submission.
4. Spanish, plain, and unambiguous in every label, message and empty state.
5. The Dragon Ball world lives in the material and typography, never in unlicensed official artwork.

## Accessibility & Inclusion
Keyboard-navigable forms and tables, visible focus states, sufficient contrast, semantic HTML and labeled inputs. 