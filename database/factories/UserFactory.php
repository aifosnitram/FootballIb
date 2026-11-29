<?php

namespace Database\Factories;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * @extends Factory<User>
 */
class UserFactory extends Factory
{
    protected static int $counter = 0;

    protected static ?string $password;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        // Un numero de serie fa unic el correu: nom.llinatge.n@abc.com
        $n = ++self::$counter;
        $nom = self::net(strtolower(fake()->firstName()));
        $llinatge = self::net(strtolower(fake()->lastName()));

        return [
            'name' => fake()->firstName(),
            'lastname' => fake()->lastName(),
            // El dni es unic a la taula, aixi que no pot ser 99999999Z a tots cent.
            'dni' => fake()->unique()->numerify('########') . 'Z',
            'phone' => fake()->unique()->regexify('[0-9]{9}'),
            'email' => $nom . '.' . $llinatge . '.' . $n . '@abc.com',
            'email_verified_at' => now(),
            'password' => static::$password ??= Hash::make('12345678'),
            'role_id' => Role::where('name', 'visitant')->value('id'),
            'remember_token' => Str::random(10),
        ];
    }

    // Treu accents, espais i signes perque el correu sigui valid.
    private static function net(string $text): string
    {
        $text = str_replace([' ', "'", '-'], '', $text);

        return strtr($text, [
            'á' => 'a', 'é' => 'e', 'í' => 'i', 'ó' => 'o', 'ú' => 'u',
            'ñ' => 'n', 'ü' => 'u', 'à' => 'a', 'è' => 'e', 'ò' => 'o', 'ç' => 'c',
        ]);
    }
}
