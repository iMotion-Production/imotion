<?php

namespace App\Http\Controllers\Provider;

use App\Http\Controllers\Controller;
use App\Models\Provider;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public const MESSAGES = [
        'ssm_number.regex' => 'Enter your SSM number as it appears on the certificate.',
        'whatsapp.regex' => 'Enter a WhatsApp number with 9 to 15 digits, for example +60123456789.',
        'products.required' => 'Choose at least one thing you print.',
    ];

    /** Fields used to check that a business is real. */
    public static function identityRules(): array
    {
        return [
            'business_name' => ['required', 'string', 'max:120'],
            'contact_name' => ['required', 'string', 'max:100'],
            'ssm_number' => ['required', 'string', 'regex:/^[A-Za-z0-9\-() ]{5,30}$/'],
            'whatsapp' => ['required', 'string', 'regex:/^\+?[0-9]{9,15}$/'],
            'address' => ['required', 'string', 'max:500'],
            'state' => ['required', Rule::in(config('providers.states'))],
        ];
    }

    public function edit(Request $request): View
    {
        return view('provider.profile', ['provider' => $request->user()]);
    }

    public function update(Request $request): RedirectResponse
    {
        $request->merge(['whatsapp' => preg_replace('/[\s\-()]/', '', (string) $request->input('whatsapp'))]);

        $data = $request->validate(self::identityRules() + [
            'products' => ['required', 'array', 'min:1'],
            'products.*' => [Rule::in(array_keys(config('providers.products')))],
            'min_quantity' => ['required', 'integer', 'min:1', 'max:1000000'],
            'lead_days' => ['required', 'integer', 'min:1', 'max:365'],
            'price_note' => ['nullable', 'string', 'max:200'],
        ], self::MESSAGES);

        $data['products'] = array_values($data['products']);
        $data['is_available'] = $request->boolean('is_available');

        $provider = $request->user();
        $provider->fill($data);

        $recheck = $provider->status === Provider::APPROVED && $provider->isDirty(Provider::REVIEWED_FIELDS);
        if ($recheck) {
            $provider->forceFill(['status' => Provider::PENDING, 'approved_at' => null]);
        }
        $provider->save();

        return redirect()->route('provider.dashboard')->with('status', $recheck
            ? 'Saved. Because your business details changed, we will check them again before you are listed.'
            : 'Saved.');
    }
}
