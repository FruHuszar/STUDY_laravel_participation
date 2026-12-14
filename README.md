# Participation

## Feladatok

### 1. Aggregáló függvény
Az események átlagos early bird ára (AVG).

`graphql/schema.graphql`
```graphql
averageEarlyBirdPrice: Float
    @aggregate(model: "Event", column: "early_bird_price", function: AVG)
```

### 2. Nyers SQL lekérdezés
Azon események címei, ahol még tart az early bird időszak.

`app/GraphQL/Queries/ActiveEarlyBirdEvents.php`
```php
$events = DB::select('SELECT title FROM events WHERE early_bird_until >= ?', [now()]);
```

`graphql/schema.graphql`
```graphql
activeEarlyBirdEvents: [String!]!
    @field(resolver: "App\\GraphQL\\Queries\\ActiveEarlyBirdEvents")
```

### 3. Jogosultságkezelés
Regisztrációt csak bejelentkezett felhasználó törölhet, és csak a sajátját.

`graphql/Mutations/registration.graphql`
```graphql
deleteRegistration(id: ID! @eq): Registration
    @guard(with: ["api"])
    @can(ability: "delete", find: "id")
    @field(resolver: "App\\GraphQL\\Mutations\\RegistrationMutation@delete")
```

`app/Policies/RegistrationPolicy.php`
```php
public function delete(User $user, Registration $registration): bool
{
    return $user->id === $registration->user_id;
}
```

A bejelentkezéshez: `login` mutáció (`graphql/Mutations/auth.graphql`, `app/GraphQL/Mutations/Login.php`), Sanctum tokennel.