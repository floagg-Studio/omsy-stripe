# omsy-stripe

Module de paiement **Stripe** pour la plateforme Omsy (floagg Studio). Il encapsule le SDK officiel `stripe-php` et expose des méthodes simples pour créer et annuler des paiements, ainsi que pour onboarder des comptes connectés Stripe Connect.

![PHP](https://img.shields.io/badge/PHP-%E2%89%A5%207.2-777BB4?logo=php&logoColor=white)
![Stripe SDK](https://img.shields.io/badge/stripe--php-20.0.0-635BFF?logo=stripe&logoColor=white)
![Statut](https://img.shields.io/badge/statut-en%20d%C3%A9veloppement-orange)

## Fonctionnalités

- Création d'un **PaymentIntent** en euros (`payementCreate`)
- Annulation d'un paiement (`payementCancel`)
- Création d'un compte **Stripe Connect Express** (France) avec lien d'onboarding (`accountCreate`)
- SDK `stripe-php` embarqué (v23.1.0), aucune installation Composer nécessaire

## Structure

```
omsy-stripe/
├── main.php                    # Classe Stripe (point d'entrée du module)
├── api/v1/
│   ├── create_intent.php       # Endpoint : création d'un paiement (à implémenter)
│   └── connect_success.php     # Endpoint : retour d'onboarding Connect (à implémenter)
└── stripe-php/                 # SDK Stripe officiel (vendored)
```

## Prérequis

- PHP **7.2+** avec les extensions `curl`, `json` et `mbstring`
- Le noyau Omsy (`__OmsyMain`, `__Root`, module `OmsyHttp`)
- Un compte [Stripe](https://dashboard.stripe.com/) et une clé secrète API

## Configuration

Le module lit sa configuration dans `__OmsyMain->__Applications->stripe` :

Ajoutez ce bloc dans la section `<applications>` de `Core.xml` :

```xml
<applications>
	<stripe>
		<public>pk_...</public>
		<secret>sk_...</secret>
		<refresh>/api/stripe/v1/refresh</refresh>
	</stripe>
</applications>
```

| Clé       | Description                                                       |
|-----------|-------------------------------------------------------------------|
| `public`  | Clé publiable Stripe (`pk_test_...` ou `pk_live_...`), utilisable côté front |
| `secret`  | Clé secrète Stripe (`sk_test_...` ou `sk_live_...`), seule clé lue par `main.php` |
| `refresh` | Chemin appelé si le lien d'onboarding Connect expire              |

> ⚠️ Ne commitez jamais votre clé secrète. Utilisez la clé de **test** en développement.

La clé publique (`pk_...`) est destinée au front (Stripe.js) ; la clé secrète (`sk_...`) reste côté serveur.

Le fichier `main.php` charge le SDK depuis `usr/plugin/floaggSystem/stripe-php/init.php` : le dossier du module doit donc être installé à cet emplacement (ou le chemin adapté).

## Utilisation

Le module s'instancie une fois et devient accessible via la constante globale `__Stripe`.

```php
// Créer un paiement de 12,50 €  (montant en centimes)
$payment = __Stripe->payementCreate(1250);

// [
//   'payment_amount' => 1250,
//   'clientSecret'   => 'pi_..._secret_...',   // à envoyer au front (Stripe.js)
//   'paymentId'      => 'pi_...'
// ]

// Annuler un paiement
__Stripe->payementCancel('pi_...');

// Onboarder un compte connecté (Express, FR)
__Stripe->accountCreate();
```

Côté front, utilisez le `clientSecret` avec [Stripe.js / Payment Element](https://docs.stripe.com/payments/payment-element) pour finaliser le paiement.

## API

### `payementCreate(int $amount): ?array`
Crée un PaymentIntent en `eur`. `$amount` est exprimé en **centimes**. Retourne `null` en cas d'échec.

### `payementCancel(string $payment_intent)`
Récupère puis annule le PaymentIntent. Retourne l'objet Stripe mis à jour.

### `accountCreate()`
Crée un compte Connect `express` (pays `FR`) puis génère un lien d'onboarding (`account_onboarding`) dont le `return_url` pointe vers `/api/stripe/v1/connect_success`.

## État du projet

- [x] Création / annulation de paiements
- [ ] Endpoint `create_intent` (fichier vide pour l'instant)
- [ ] Endpoint `connect_success` (fichier vide pour l'instant)
- [ ] Finalisation de `accountCreate` (persistance de l'ID du compte, retour de l'URL d'onboarding)
- [ ] Webhooks Stripe
- [ ] Gestion des frais (`$fees`)

## Licence

Le code du module appartient à floagg Studio. Le dossier `stripe-php/` est distribué sous sa propre licence MIT (voir `stripe-php/LICENSE`).