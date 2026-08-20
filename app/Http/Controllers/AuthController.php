<?php

namespace App\Http\Controllers;

use App\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:6|confirmed'
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password)
        ]);

        Auth::login($user);
        return redirect('/')->with('success', 'Compte créé avec succès !');
    }

    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        if (Auth::attempt($credentials, $request->remember)) {
            $request->session()->regenerate();
            return redirect('/')->with('success', 'Connecté avec succès !');
        }

        return back()->withErrors([
            'email' => 'Email ou mot de passe incorrect.',
        ]);
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }

    // ⬇️ SEULE CETTE MÉTHODE CHANGE ⬇️
    public function dashboard()
    {
        $weather = null;
        $latitude = 4.0511;
        $longitude = 9.7679;
        $ville = 'Goma';

        try {
            $url = "https://api.open-meteo.com/v1/forecast?latitude={$latitude}&longitude={$longitude}&current_weather=true&timezone=auto&forecast_days=1";
            $response = file_get_contents($url);
            $data = json_decode($response, true);

            if (isset($data['current_weather'])) {
                $weather = [
                    'temp' => round($data['current_weather']['temperature']),
                    'description' => $this->getWeatherDescription($data['current_weather']['weathercode']),
                    'icon' => $this->getWeatherIcon($data['current_weather']['weathercode']),
                    'city' => $ville,
                ];
            }
        } catch (\Exception $e) {
            $weather = null;
        }

        if (!$weather) {
            $weather = [
                'temp' => 28,
                'description' => 'Ensoleillé',
                'icon' => '01d',
                'city' => $ville,
            ];
        }

        return view('dashboard', compact('weather'));
    }

    // Fonctions utilitaires pour la météo
    private function getWeatherDescription($code)
    {
        $descriptions = [
            0 => 'Ciel dégagé', 1 => 'Principalement dégagé', 2 => 'Partiellement nuageux',
            3 => 'Nuageux', 45 => 'Brumeux', 51 => 'Bruine légère', 61 => 'Pluie légère',
            63 => 'Pluie modérée', 65 => 'Pluie forte', 71 => 'Neige légère', 73 => 'Neige modérée',
            80 => 'Averses légères', 81 => 'Averses modérées', 95 => 'Orage',
        ];
        return $descriptions[$code] ?? 'Ensoleillé';
    }

    private function getWeatherIcon($code)
    {
        $icons = [
            0 => '01d', 1 => '02d', 2 => '03d', 3 => '04d', 45 => '50d',
            51 => '09d', 61 => '10d', 63 => '10d', 65 => '10d', 71 => '13d',
            80 => '09d', 81 => '09d', 95 => '11d',
        ];
        return $icons[$code] ?? '01d';
    }
    // ⬆️ FIN DES CHANGEMENTS ⬆️

    public function home()
    {
        return view('home');
    }
}