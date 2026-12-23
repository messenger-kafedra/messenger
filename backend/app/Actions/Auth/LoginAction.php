<?php

namespace App\Actions\Auth;

use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Symfony\Component\HttpKernel\Exception\HttpException;

class LoginAction
{
    public function __construct(private CreateSessionAction $sessions)
    {
    }

    public function execute(string $login, string $password, ?string $device, ?string $ip): array
    {
        return DB::transaction(function () use ($login, $password, $device, $ip) {
            $query = str_starts_with($login, '+')
                ? User::where('phone', $login)
                : User::byUsername($login);

            $user = $query->lockForUpdate()->first();

            if (!$user || !password_verify($password, $user->password_hash)) {
                throw new HttpException(401, 'Неверные данные для входа. Проверьте логин и пароль');
            }

            if ($user->status !== 'active') {
                throw new HttpException(403, 'Ваш аккаунт заблокирован. Обратитесь в поддержку');
            }

            if (Hash::needsRehash($user->password_hash) && strlen($password) <= 72) {
                $user->update(['password_hash' => Hash::make($password)]);
            }

            return [$user, $this->sessions->execute($user, $device, $ip)];
        });
    }
}
