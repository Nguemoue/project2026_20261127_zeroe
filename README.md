# zeroe

Le `==` qui authentifie un autre mot de passe.  
The `==` that logs in a different password.

```text
md5("240610708") == md5("QNKCDZO")   →  true
hash_equals(...)                     →  false
```

PHP 8 a rendu `0 == "foo"` faux. Il n'a pas touché aux chaînes numériques. `0e4620…` et `0e8304…` sont deux md5 différents, et les deux valent le nombre **0**. Un `==`, un `!=`, un `switch` ou un `in_array` sans `true` dit oui.

`zeroe` est un scanner **sans dépendance** qui lit du PHP et montre la ligne.

```bash
php zeroe.php --prove
php zeroe.php src/
```

```text
Preuve, sur cet interpréteur PHP :

  "0e111" == "0e222"
  → true     deux textes différents, un seul nombre : 0

  md5("240610708") = 0e462097431906509019562988736854
  md5("QNKCDZO")   = 0e830400451993494058024219903391
  ==            → true
  ===           → false
  hash_equals   → false
  == 0          → true
```

```text
zeroe — le == qui authentifie un autre mot de passe

examples/buggy.php
  HIGH  hash-loose          7  return md5($password) == $storedHash;
        == ou != traite l'empreinte comme un nombre. md5("240610708") == md5("QNKCDZO") vaut true, et md5(...) == 0 aussi.
        → hash_equals(), ou ===. Jamais ==.
```

Code de sortie `1` dès qu'une trouvaille atteint le seuil. Branchable en CI.

---

## Pourquoi ce bug est réel

Ce n'est pas une astuce de quiz. C'est un login qui accepte un autre mot de passe, parce que l'empreinte a été comparée comme un nombre.

```php
if (md5($password) == $storedHash) {
    // "240610708" et "QNKCDZO" passent tous les deux
}

if (md5($password) == 0) {
    // vrai pour les deux : l'empreinte 0e… vaut 0
}
```

Même piège en sha1 : `sha1("aaroZmOk") == sha1("aaO8zKZF")` vaut `true`.

| Écriture | Ce qui arrive vraiment |
| --- | --- |
| `md5($a) == $b`, `sha1($a) != $b`, `hash(...) == $b` | notation scientifique : deux `0e…` différents sont égaux, et égaux à `0` |
| `$token == $expected` | `"0e111" == "0e222"` vaut `true` |
| `switch (md5($pin))` | `switch` compare avec `==`. Les deux empreintes tombent dans le même `case` |
| `in_array($apiKey, $allowed)` | sans `true`, la liste « contient » l'autre chaîne `0e…` |
| `password_hash($password, PASSWORD_DEFAULT) == $stored` | un sel neuf à chaque appel. Ça ne vérifie pas le mot de passe |
| `hash_equals($stored, md5($password))` | sûr : comparaison binaire, temps constant |
| `md5($password) === $stored` | sûr contre `0e…` (pas contre une fuite de temps) |
| `in_array($apiKey, $allowed, true)` | sûr : le troisième argument coupe le jouglage |
| `password_verify($password, $stored)` | sûr |

La forme juste :

```php
function accepts(string $password, string $storedHash): bool
{
    return hash_equals($storedHash, md5($password));
}

function keyAllowed(string $apiKey, array $allowed): bool
{
    return in_array($apiKey, $allowed, true);
}
```

`examples/fixed.php` rejoue les deux md5 avec `hash_equals` et `===`. Les deux disent `false`.

## Installation

PHP **8.1+**. Rien à `composer require`.

```bash
git clone https://github.com/Nguemoue/project2026_20261127_zeroe.git
cd project2026_20261127_zeroe
php zeroe.php --self-test
php zeroe.php --lang=fr chemin/vers/src
```

## Usage

```bash
php zeroe.php [options] <fichier-ou-dossier>...
```

| Option | Effet |
| --- | --- |
| `--lang=fr` ou `--lang=en` | Langue des messages. Défaut : `en`, ou `fr` si `LANG` commence par `fr`. |
| `--json` | Sortie JSON pour la CI |
| `--min=high` | Seuil : `high` (défaut) ou `medium` |
| `--ignore=regle,regle` | Tait des règles |
| `--no-color` | Pas d'ANSI |
| `--prove` | Montre le `true` du md5 sur **ce** PHP |
| `--self-test` | Joue les fixtures du dépôt |

Une ligne qui contient le commentaire `zeroe:ignore` est sautée.

Dossiers ignorés : `vendor/`, `node_modules/`, `.git/`. Extensions lues : `.php`, `.phtml`, `.inc`.

### Règles

| Règle | Niveau | Exemple |
| --- | --- | --- |
| `hash-loose` | high | `md5($password) == $stored`, `hash('sha256', $pin) != $signature`, `md5($password) == 0` |
| `password-loose` | high | `password_hash($password, PASSWORD_DEFAULT) == $stored` |
| `token-loose` | high | `$token == $expectedToken` |
| `switch-hash` | high | `switch (md5($pin))` |
| `in-array-loose` | high | `in_array($apiKey, $allowed)`, `in_array($apiKey, $allowed, false)` |
| `in-array-dynamic` | medium | `in_array($token, $allowed, $strict)` |

`===`, `!==`, `hash_equals()` et `password_verify()` ne sont pas signalés. `== null`, `== false` et `== ''` non plus : ce ne sont pas deux secrets.

Ce n'est pas PHPStan. Un secret caché dans une variable nommée `$value` n'est pas vu. Un `==` voulu se tait avec `zeroe:ignore`.

## Pour partager

> PHP 8 n'a pas tué ce bug.  
> `md5("240610708") == md5("QNKCDZO")` vaut encore **true**.  
> Deux empreintes différentes, un login qui dit oui. `== 0` dit oui aussi.  
> `hash_equals()` dit non. Scanner sans dépendance : `php zeroe.php src/`

## Vérifier

```bash
php zeroe.php --self-test
php examples/fixed.php
```

Le self-test exige, sur la machine qui le lance : le `true` des deux md5, des deux sha1 et de `"0e111" == "0e222"`, le `false` de `===`, de `hash_equals` et de `0 == "foo"`, les règles de `examples/buggy.php`, le silence de `examples/safe.php`, de `examples/fixed.php` et de `zeroe.php` lui-même, et que `examples/vendor/` ne soit pas lu.

## Licence

MIT.
