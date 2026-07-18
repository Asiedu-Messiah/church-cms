<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreEventRequest;
use App\Models\Attendance;
use App\Models\Branch;
use App\Models\Event;
use App\Models\Member;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\URL;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class EventController extends Controller
{
    public function index(Request $request)
    {
        $events = Event::query()
            ->with('branch')
            ->when($request->get('scope', 'upcoming') === 'upcoming', fn ($q) => $q->upcoming(), fn ($q) => $q->past())
            ->paginate(12)
            ->withQueryString();

        return view('events.index', compact('events'));
    }

    public function create()
    {
        $this->authorize('manage events', Event::class);

        $branches = Branch::orderBy('name')->get();

        return view('events.create', compact('branches'));
    }

    public function store(StoreEventRequest $request)
    {
        $data = $request->validated();
        $data['created_by'] = $request->user()->id;

        $event = Event::create($data);

        return redirect()->route('events.show', $event)->with('status', 'Event created successfully.');
    }

    public function show(Event $event)
    {
        $event->load(['branch', 'rsvps.member']);

        return view('events.show', compact('event'));
    }

    public function edit(Event $event)
    {
        $this->authorize('manage events', Event::class);

        $branches = Branch::orderBy('name')->get();

        return view('events.edit', compact('event', 'branches'));
    }

    public function update(StoreEventRequest $request, Event $event)
    {
        $event->update($request->validated());

        return redirect()->route('events.show', $event)->with('status', 'Event updated successfully.');
    }

    public function destroy(Event $event)
    {
        $this->authorize('manage events', Event::class);

        $event->delete();

        return redirect()->route('events.index')->with('status', 'Event deleted.');
    }

    public function rsvp(Request $request, Event $event)
    {
        $request->validate(['status' => 'required|in:attending,not_attending,maybe']);

        $member = $request->user()->member;
        abort_unless($member, 403, 'No member profile linked to this account.');

        $event->rsvps()->updateOrCreate(
            ['member_id' => $member->id],
            ['status' => $request->status, 'responded_at' => now()]
        );

        return back()->with('status', 'RSVP recorded. Thank you!');
    }

    public function checkIn(Request $request, Event $event)
    {
        $this->authorize('manage events', Event::class);

        $request->validate(['member_id' => 'required|exists:members,id']);

        Attendance::firstOrCreate([
            'event_id' => $event->id,
            'member_id' => $request->member_id,
        ], ['checked_in_at' => now()]);

        return back()->with('status', 'Attendance recorded.');
    }

    /**
     * Show a printable/projectable QR code that links to the public self check-in kiosk
     * for this event. Staff display this on a screen or print it at the entrance; members
     * scan it with their phone to mark themselves present without staff intervention.
     */
    public function qrCode(Event $event)
    {
        $this->authorize('manage events', Event::class);

        $kioskUrl = URL::temporarySignedRoute('events.kiosk', now()->addHours(24), ['event' => $event->id]);
        $qrSvg = QrCode::size(280)->generate($kioskUrl);

        return view('events.qr-code', compact('event', 'kioskUrl', 'qrSvg'));
    }

    /**
     * Public kiosk landing page reached by scanning the event QR code. No staff account
     * needed — a member finds themselves by phone number and checks themselves in.
     * Protected by Laravel's signed-URL middleware so the link can't be guessed or reused
     * for a different event.
     */
    public function kiosk(Request $request, Event $event)
    {
        abort_unless($request->hasValidSignature(), 403, 'This check-in link has expired. Please ask a staff member to regenerate the QR code.');

        // Trust this browser session for the rest of the kiosk flow (lookup + confirm),
        // since those are simple POSTs from the same page and don't carry the signature.
        $request->session()->put("kiosk-verified-{$event->id}", true);

        return view('events.kiosk', compact('event'));
    }

    public function kioskLookup(Request $request, Event $event)
    {
        abort_unless($request->session()->get("kiosk-verified-{$event->id}"), 403, 'Please scan the QR code again to start a new check-in.');

        $request->validate(['phone' => 'required|string']);

        $member = Member::where('phone', $request->phone)->orWhere('phone', '+233' . ltrim($request->phone, '0'))->first();

        if (! $member || $member->branch_id !== $event->branch_id) {
            return back()->withErrors(['phone' => 'No matching member found for this branch. Please see an usher for help.'])->withInput();
        }

        $alreadyCheckedIn = Attendance::where('event_id', $event->id)->where('member_id', $member->id)->exists();

        return view('events.kiosk-confirm', compact('event', 'member', 'alreadyCheckedIn'));
    }

    public function kioskConfirm(Request $request, Event $event)
    {
        abort_unless($request->session()->get("kiosk-verified-{$event->id}"), 403, 'Please scan the QR code again to start a new check-in.');

        $request->validate(['member_id' => 'required|exists:members,id']);

        Attendance::firstOrCreate([
            'event_id' => $event->id,
            'member_id' => $request->member_id,
        ], ['checked_in_at' => now()]);

        $member = Member::find($request->member_id);

        return view('events.kiosk-success', compact('event', 'member'));
    }
}
