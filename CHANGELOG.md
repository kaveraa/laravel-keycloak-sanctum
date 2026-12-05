# Changelog

**FR** Toutes les évolutions notables du paquet sont listées ici. Le format suit [Keep a Changelog](https://keepachangelog.com/fr/1.1.0/) et le projet respecte le [versionnage sémantique](https://semver.org/lang/fr/).

**EN** All important changes of the package are listed here. The format follows [Keep a Changelog](https://keepachangelog.com/en/1.1.0/) and the project uses [semantic versioning](https://semver.org/).

## [Unreleased]

## [1.2.0] - 2026-12-05

### Added

- **FR** `/sso/login?state=...` : le `state` envoyé par le front revient dans la redirection vers le front, avec le code ou l'erreur. Le front vérifie ainsi que le code vient d'une connexion qu'il a lancée (protection contre le CSRF de connexion). Nécessaire pour `@kaveraa/keycloak-sanctum-vue` 2.x.
  **EN** `/sso/login?state=...`: the `state` sent by the front-end comes back in the redirect to the front-end, with the code or the error. The front-end can check that the code comes from a login it started (login CSRF protection). Required by `@kaveraa/keycloak-sanctum-vue` 2.x.

## [1.1.0] - 2026-12-05

### Changed

- **FR** Les jetons Sanctum expirent par défaut 8 heures après la connexion (`KEYCLOAK_SANCTUM_TOKEN_EXPIRATION=480`). Une valeur vide supprime la limite.
  **EN** Sanctum tokens now expire 8 hours after login by default (`KEYCLOAK_SANCTUM_TOKEN_EXPIRATION=480`). An empty value removes the limit.
- **FR** Avec `'claim' => 'email'`, la connexion est refusée si l'e-mail n'est pas vérifié dans Keycloak (`?error=invalid_user`).
  **EN** With `'claim' => 'email'`, the login is refused when the e-mail is not verified in Keycloak (`?error=invalid_user`).

### Fixed

- **FR** Un back-channel logout rejoué par Keycloak après un échec est de nouveau accepté, au lieu d'être refusé comme déjà utilisé.
  **EN** A back-channel logout retried by Keycloak after a failure is accepted again, instead of being refused as already used.
- **FR** Un code d'échange est refusé si Keycloak a fermé la session avant l'échange.
  **EN** An exchange code is refused when Keycloak ended the session before the exchange.
- **FR** Les données du code d'échange, dont l'`id_token`, sont chiffrées dans le cache, et deux échanges simultanés du même code ne donnent plus deux jetons.
  **EN** The exchange code data, including the `id_token`, is encrypted in the cache, and two parallel exchanges of the same code no longer give two tokens.
- **FR** Un claim manquant, une valeur unique déjà utilisée ou des clés Keycloak invalides redirigent avec une erreur au lieu de renvoyer une erreur 500.
  **EN** A missing claim, a unique value already used or invalid Keycloak keys redirect with an error instead of returning a 500 error.
- **FR** Le jeton Sanctum et sa session Keycloak sont créés dans une même transaction.
  **EN** The Sanctum token and its Keycloak session are created in the same transaction.
- **FR** Les rôles ne sont lus en base qu'une fois par requête.
  **EN** Roles are read from the database only once per request.

## [1.0.4] - 2026-10-08

### Documentation

- **FR** L'URL de la bannière du README pointe sur un commit précis, plus sur la branche `main`, pour que les sites qui affichent le README montrent toujours la bannière en cours. Le guide de contribution explique la marche à suivre quand la bannière change.
  **EN** The README banner URL now points to a fixed commit instead of the `main` branch, so sites that show the README always display the current banner. The contributing guide explains what to do when the banner changes.

### Maintenance

- **FR** Tests lancés sur PHP 8.5 et PHPUnit 13 accepté en développement. Aucun changement dans le code.
  **EN** Tests run on PHP 8.5 and PHPUnit 13 allowed for development. No code change.
- **FR** Les commentaires du code sont réécrits en anglais simple. Aucun changement dans le code.
  **EN** Code comments are rewritten in simple English. No code change.

## [1.0.3] - 2026-09-29

### Maintenance

- **FR** Configuration Dependabot ajoutée et actions de la CI mises à jour (`actions/checkout` v7, `ramsey/composer-install` v4). Aucun changement dans le code.
  **EN** Dependabot configuration added and CI actions updated (`actions/checkout` v7, `ramsey/composer-install` v4). No code change.

## [1.0.2] - 2026-09-29

### Documentation

- **FR** La description du paquet dans `composer.json` est maintenant en anglais.
  **EN** The package description in `composer.json` is now in English.

## [1.0.1] - 2026-09-29

### Documentation

- **FR** Le README affiché par défaut est maintenant en anglais (`README.md`), le français est dans `README.fr.md`.
  **EN** The default README is now in English (`README.md`), the French version is in `README.fr.md`.

## [1.0.0] - 2026-09-25

### Ajouté / Added

- **FR** Connexion Keycloak pour une application front avec une API Laravel : redirection, retour, puis échange d'un code à usage unique contre un jeton Sanctum.
  **EN** Keycloak login for a front-end application with a Laravel API: redirect, callback, then exchange of a one-time code for a Sanctum token.
- **FR** Vérification des jetons Keycloak (signature, dates, émetteur, destinataire), clés gardées en cache et rechargées quand Keycloak en change.
  **EN** Keycloak token checks (signature, dates, issuer, audience), keys cached and reloaded when Keycloak changes them.
- **FR** Utilisateurs retrouvés ou créés à la connexion, colonne d'identification et attributs configurables.
  **EN** Users found or created at login, with a configurable id column and attributes.
- **FR** Rôles lus dans le jeton (realm, client ou les deux), table de correspondance, rôle par défaut, middleware `keycloak.role`.
  **EN** Roles read from the token (realm, client or both), mapping table, default role, `keycloak.role` middleware.
- **FR** Déconnexion depuis le front, depuis Keycloak (back-channel logout) et après inactivité.
  **EN** Logout from the front-end, from Keycloak (back-channel logout) and after inactivity.
- **FR** Commande `keycloak-sanctum:install`, événements `KeycloakLogin` et `KeycloakLogout`, points de personnalisation.
  **EN** `keycloak-sanctum:install` command, `KeycloakLogin` and `KeycloakLogout` events, customization hooks.

[1.2.0]: https://github.com/kaveraa/laravel-keycloak-sanctum/compare/v1.1.0...v1.2.0
[1.1.0]: https://github.com/kaveraa/laravel-keycloak-sanctum/compare/v1.0.4...v1.1.0
[1.0.4]: https://github.com/kaveraa/laravel-keycloak-sanctum/compare/v1.0.3...v1.0.4
[1.0.3]: https://github.com/kaveraa/laravel-keycloak-sanctum/compare/v1.0.2...v1.0.3
[1.0.2]: https://github.com/kaveraa/laravel-keycloak-sanctum/compare/v1.0.1...v1.0.2
[1.0.1]: https://github.com/kaveraa/laravel-keycloak-sanctum/compare/v1.0.0...v1.0.1
[1.0.0]: https://github.com/kaveraa/laravel-keycloak-sanctum/releases/tag/v1.0.0
