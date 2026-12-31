<?php

namespace App\Support;

use Illuminate\Support\Carbon;
use Illuminate\Validation\Rule;

/** The client details, emergency contact and guardian parts of the booking form. */
class Intake
{
    public const MIN_AGE = 14;

    public const RELATIONS = ['Parent', 'Spouse', 'Partner', 'Sibling', 'Friend', 'Guardian', 'Other'];

    public const GUARDIANS = ['Mother', 'Father', 'Court-Appointed Legal Guardian'];

    /** Fields kept encrypted on the order. */
    public const FIELDS = ['dob', 'city', 'ec_name', 'ec_relation', 'ec_phone', 'g_name', 'g_relation', 'g_email', 'g_phone', 'ec2_name', 'ec2_phone'];

    public const GUARDIAN_FIELDS = ['g_name', 'g_relation', 'g_email', 'g_phone', 'ec2_name', 'ec2_phone'];

    public static function phone(?string $value): string
    {
        $phone = preg_replace('/\D/', '', (string) $value);
        if (strlen($phone) === 12 && str_starts_with($phone, '91')) {
            return substr($phone, 2);
        }

        return strlen($phone) === 11 && $phone[0] === '0' ? substr($phone, 1) : $phone;
    }

    public static function text(?string $value): string
    {
        return trim(preg_replace('/[\p{C}\s]+/u', ' ', (string) $value) ?? '');
    }

    public static function age(?string $dob): ?int
    {
        return $dob && Carbon::hasFormat($dob, 'Y-m-d') ? (int) Carbon::parse($dob)->diffInYears(today()) : null;
    }

    public static function isMinor(?string $dob): bool
    {
        $age = self::age($dob);

        return $age !== null && $age < 18;
    }

    /** The free Discovery Call ($brief) only asks for the client's own details. */
    public static function rules(?string $dob, bool $brief = false): array
    {
        $rules = [
            'dob' => 'required|date_format:Y-m-d|after:1900-01-01|before_or_equal:'.today()->subYears(self::MIN_AGE)->toDateString(),
            'city' => 'required|string|min:2|max:120',
        ];
        if ($brief) {
            return $rules;
        }
        $rules += [
            'ec_name' => 'required|string|min:2|max:100',
            'ec_relation' => ['required', Rule::in(self::RELATIONS)],
            'ec_phone' => 'required|digits_between:8,15',
        ];

        return ! self::isMinor($dob) ? $rules : $rules + [
            'g_name' => 'required|string|min:2|max:100',
            'g_relation' => ['required', Rule::in(self::GUARDIANS)],
            'g_email' => 'required|email|max:190|different:email',
            'g_phone' => 'required|digits_between:8,15',
            'ec2_name' => 'nullable|required_with:ec2_phone|string|max:100',
            'ec2_phone' => 'nullable|required_with:ec2_name|digits_between:8,15',
        ];
    }

    public static function messages(): array
    {
        return [
            'dob.before_or_equal' => 'HealTalks can only support clients aged 14 or older. If a younger child needs help now, please call Tele-MANAS on 14416 (free, 24x7).',
            'dob.*' => 'Please enter your date of birth.',
            'city.*' => 'Please enter your current city and state.',
            'ec_name.*' => 'Please enter your emergency contact\'s full name.',
            'ec_relation.*' => 'Please choose how your emergency contact is related to you.',
            'ec_phone.*' => 'Please enter a valid phone number for your emergency contact.',
            'g_name.*' => 'Please enter the parent or legal guardian\'s full name.',
            'g_relation.*' => 'Please choose how the guardian is related to the client.',
            'g_email.different' => 'The guardian\'s email must be different from the client\'s, because the consent form is sent to it.',
            'g_email.*' => 'Please enter a valid email address for the guardian.',
            'g_phone.*' => 'Please enter a valid phone number for the guardian.',
            'ec2_name.*' => 'Please enter both a name and a phone number for the secondary emergency contact, or leave both empty.',
            'ec2_phone.*' => 'Please enter both a name and a valid phone number for the secondary emergency contact, or leave both empty.',
        ];
    }
}
