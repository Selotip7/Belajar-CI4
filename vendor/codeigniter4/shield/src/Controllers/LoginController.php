<?php

declare(strict_types=1);

/**
 * This file is part of CodeIgniter Shield.
 *
 * (c) CodeIgniter Foundation <admin@codeigniter.com>
 *
 * For the full copyright and license information, please view
 * the LICENSE file that was distributed with this source code.
 */

namespace CodeIgniter\Shield\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\RedirectResponse;
use CodeIgniter\Shield\Authentication\Authenticators\Session;
use CodeIgniter\Shield\Traits\Viewable;
use CodeIgniter\Shield\Validation\ValidationRules;

class LoginController extends BaseController
{
    use Viewable;

    /**
     * Displays the form the login to the site.
     *
     * @return RedirectResponse|string
     */
    public function loginView()
    {

        // auth()->loggedIn() → memeriksa apakah user saat ini sudah terautentikasi (ada sesi aktif).

        // Jika sudah login, user tidak perlu melihat form login lagi.

        // config('Auth')->loginRedirect() → mengambil URL tujuan setelah login.

        // Default biasanya /dashboard atau yang didefinisikan di file app/Config/Auth.php.

        // Jadi redirect terjadi ke dashboard atau halaman utama aplikasi.
        if (auth()->loggedIn()) {
            return redirect()->to(config('Auth')->loginRedirect());
        }



    //auth('session') → memanggil authentikator tipe session (bisa ada type lain seperti token, API key, dsb).

    // getAuthenticator() → mengembalikan objek Session authenticator untuk login, logout, dan cek aksi tambahan.

    // Ini berguna untuk mengecek apakah ada aksi tambahan yang harus dilakukan sebelum login lengkap, seperti:

    // Two-factor authentication (OTP)

    // Verifikasi email sementara

    // Proses keamanan lain yang di-define oleh Shield
        /** @var Session $authenticator */
        $authenticator = auth('session')->getAuthenticator();


        //hasAction() → mengecek apakah ada aksi yang belum selesai sebelum user bisa login sepenuhnya.
        // Contoh: user sudah memasukkan username & password benar tapi perlu verifikasi OTP.

        // Jika true, maka user diarahkan ke route:
        // route('auth-action-show')
        // Route ini biasanya didefinisikan di file routes Shield (Routes.php) dan akan memanggil controller untuk menampilkan aksi tambahan (OTP, verifikasi email, dsb).

        // ➡ Arahnya: /auth-action/show (contoh default, tergantung route Shield).
        // If an action has been defined, start it up.
        if ($authenticator->hasAction()) {
            return redirect()->route('auth-action-show');
        }

        //Jika user belum login dan tidak ada action tambahan, maka tampilkan form login.
        // setting('Auth.views')['login'] → mengambil nama file view login dari konfigurasi Config/Auth.php.
        // Contohnya:
        // public $views = [
        //     'login' => 'CodeIgniter\Shield\Views\login',
        //     ...
        // ];
        // Jadi sebenarnya yang ditampilkan bisa berupa vendor view Shield atau custom view di app/Views.
        // ➡ Arahnya: file view login, misal vendor/codeigniter4/shield/src/Views/login.php.
        return $this->view(setting('Auth.views')['login']);
    }

    /**
     * Attempts to log the user in.
     */
    public function loginAction(): RedirectResponse
    {
        // Validate here first, since some things,
        // like the password, can only be validated properly here.
        $rules = $this->getValidationRules();

        if (! $this->validateData($this->request->getPost(), $rules, [], config('Auth')->DBGroup)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        /** @var array $credentials */
        $credentials             = $this->request->getPost(setting('Auth.validFields')) ?? [];
        $credentials             = array_filter($credentials);
        $credentials['password'] = $this->request->getPost('password');
        $remember                = (bool) $this->request->getPost('remember');

        /** @var Session $authenticator */
        $authenticator = auth('session')->getAuthenticator();

        // Tambahkan ini sebelum attempt()
if (auth()->loggedIn()) {
    auth()->logout(); // atau session()->destroy(); jika ingin paksa
}


        // Attempt to login
        $result = $authenticator->remember($remember)->attempt($credentials);
        if (! $result->isOK()) {
            //   dd($this->validator->getErrors());
            
            return redirect()->route('login')->withInput()->with('error', $result->reason());
        }

        // If an action has been defined for login, start it up.
        if ($authenticator->hasAction()) {
            return redirect()->route('auth-action-show')->withCookies();
        }

        return redirect()->to(config('Auth')->loginRedirect())->withCookies();
    }

    /**
     * Returns the rules that should be used for validation.
     *
     * @return array<string, array<string, list<string>|string>>
     */
    protected function getValidationRules(): array
    {
        $rules = new ValidationRules();

        return $rules->getLoginRules();
    }

    /**
     * Logs the current user out.
     */
    public function logoutAction(): RedirectResponse
    {
        // Capture logout redirect URL before auth logout,
        // otherwise you cannot check the user in `logoutRedirect()`.
        $url = config('Auth')->logoutRedirect();

        auth()->logout();

        return redirect()->to($url)->with('message', lang('Auth.successLogout'));
    }
}
