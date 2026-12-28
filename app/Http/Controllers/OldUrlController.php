<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class OldUrlController extends Controller
{
    public function __invoke(Request $request, string $path)
    {
        $new = preg_replace('/\.(html|php)$/', '', $path);
        if ($new === 'booking') { // links in emails already sent
            $ref = $request->query('ref');
            abort_unless(is_string($ref) && preg_match('/^[a-f0-9]{40}$/', $ref), 404);

            return redirect()->route('booking.show', $ref, 301);
        }
        abort_if(str_contains($new, 'includes/') || str_starts_with($new, 'api/'), 404);
        $new = preg_replace('~(^|/)index$~', '', $new);
        $query = $request->getQueryString();

        return redirect('/'.$new.($query ? '?'.$query : ''), 301);
    }
}
