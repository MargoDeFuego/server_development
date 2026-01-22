<?php

namespace App\Http\Controllers;

use App\Models\Thing;
use App\Models\Place;
use App\Models\UseRecord;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ThingController extends Controller
{
    public function __construct()
    {
        // Админ может только смотреть полный список
        $this->middleware('can:things.viewAll')->only(['all']);

        // Все остальные методы — только для обычных пользователей (не админа)
        $this->middleware('can:things.user')->except(['all']);
    }

    /**
     * USER INDEX:
     * - "Мои вещи"
     * - "Мне передали"
     */
    public function index()
    {
        $userId = Auth::id();

        $myThings = Thing::query()
            ->where('master_id', $userId)
            ->with(['currentUse.place', 'uses.user', 'uses.place'])
            ->get();

        $receivedUses = UseRecord::query()
            ->where('user_id', $userId)
            ->whereHas('thing', fn ($q) => $q->where('master_id', '!=', $userId))
            ->with(['thing.master', 'place'])
            ->get();

        return view('things.index', compact('myThings', 'receivedUses'));
    }

    /**
     * ADMIN: полный список вещей со всеми свойствами
     * route: /admin/things  name: admin.things
     */
    public function all()
    {
        $things = Thing::query()
            ->with([
                'master',
                'currentUse.place',
                'currentUse.user',
                'uses.user',
                'uses.place',
            ])
            ->latest('id')
            ->paginate(20);

        return view('admin.things.index', compact('things'));
    }

    public function my()
    {
        $uid = Auth::id();

        $things = Thing::query()
            ->where('master_id', $uid)
            ->with(['master:id,name', 'currentUse.place', 'currentUse.user', 'uses.user', 'uses.place'])
            ->latest('id')
            ->paginate(12);

        return view('things.my', compact('things'));
    }

    public function repair()
    {
        $things = Thing::query()
            ->with(['master:id,name', 'currentUse.place', 'currentUse.user'])
            ->whereHas('currentUse.place', fn ($q) => $q->where('repair', 1))
            ->latest('id')
            ->paginate(12);

        return view('things.repair', compact('things'));
    }

    public function work()
    {
        $things = Thing::query()
            ->with(['master:id,name', 'currentUse.place', 'currentUse.user'])
            ->whereHas('currentUse.place', fn ($q) => $q->where('work', 1))
            ->latest('id')
            ->paginate(12);

        return view('things.work', compact('things'));
    }

    public function used()
    {
        $uid = Auth::id();

        $things = Thing::query()
            ->with(['master:id,name', 'currentUse.place', 'currentUse.user', 'uses.user', 'uses.place'])
            ->where('master_id', $uid)
            ->whereHas('uses', function ($q) use ($uid) {
                $q->whereNotNull('user_id')
                    ->where('user_id', '!=', $uid)
                    ->where('amount', '>', 0);
            })
            ->latest('id')
            ->paginate(12);

        return view('things.used', compact('things'));
    }

    public function create()
    {
        $places = Place::all();
        return view('things.create', compact('places'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'wrnt' => ['nullable', 'date'],
            'place_id' => ['required', 'exists:places,id'],
            'amount' => ['nullable', 'integer', 'min:1'],
        ]);

        $thing = Thing::create([
            'name' => $data['name'],
            'description' => $data['description'] ?? null,
            'wrnt' => $data['wrnt'] ?? null,
            'master_id' => Auth::id(),
        ]);

        UseRecord::create([
            'thing_id' => $thing->id,
            'place_id' => $data['place_id'],
            'user_id' => Auth::id(),
            'amount' => $data['amount'] ?? 1,
        ]);

        return redirect()->route('things.index');
    }

    public function show(Thing $thing)
    {
        abort_unless($thing->master_id === auth()->id(), 403);

        $thing->load(['master', 'uses.user', 'uses.place', 'currentUse.place', 'currentUse.user']);

        $users = User::query()
            ->where('id', '!=', auth()->id())
            ->orderBy('name')
            ->get();

        $places = Place::orderBy('name')->get();

        return view('things.show', compact('thing', 'users', 'places'));
    }

    public function edit(Thing $thing)
    {
        abort_unless($thing->master_id === Auth::id(), 403);

        $places = Place::all();
        $thing->load(['currentUse.place', 'currentUse.user']);

        return view('things.edit', compact('thing', 'places'));
    }

    public function update(Request $request, Thing $thing)
    {
        abort_unless($thing->master_id === Auth::id(), 403);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'wrnt' => ['nullable', 'date'],
            'place_id' => ['required', 'exists:places,id'],
            'amount' => ['nullable', 'integer', 'min:1'],
        ]);

        $thing->update([
            'name' => $data['name'],
            'description' => $data['description'] ?? null,
            'wrnt' => $data['wrnt'] ?? null,
        ]);

        UseRecord::updateOrCreate(
            ['thing_id' => $thing->id, 'user_id' => Auth::id()],
            ['place_id' => $data['place_id'], 'amount' => $data['amount'] ?? 1]
        );

        return redirect()->route('things.index');
    }

    public function destroy(Thing $thing)
    {
        abort_unless($thing->master_id === Auth::id(), 403);

        $thing->delete();
        return redirect()->route('things.index');
    }

    public function transfer(Request $request, Thing $thing)
    {
        abort_unless($thing->master_id === auth()->id(), 403);

        $data = $request->validate([
            'user_id'  => ['required', 'exists:users,id', 'different:' . auth()->id()],
            'place_id' => ['required', 'exists:places,id'],
            'amount'   => ['required', 'integer', 'min:1'],
        ]);

        UseRecord::updateOrCreate(
            ['thing_id' => $thing->id, 'user_id' => $data['user_id']],
            ['place_id' => $data['place_id'], 'amount' => $data['amount']]
        );

        return redirect()
            ->route('things.show', $thing)
            ->with('success', 'Вещь передана пользователю.');
    }
}
