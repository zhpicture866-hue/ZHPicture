<?php

namespace App\Http\Controllers\Crm;

use App\Http\Controllers\Controller;
use App\Models\CrmScript;
use Illuminate\Http\Request;

class ScriptController extends Controller
{
    public function index(Request $request)
    {
        return view('crm.templates', [
            'scripts' => CrmScript::orderBy('mode')->orderBy('id')->get()
                ->sortBy(fn ($s) => $this->rank($s->stage))
                ->groupBy('stage'),
            'stages' => collect(CrmScript::STAGES)->merge(CrmScript::distinct()->pluck('stage'))->unique(),
            'editing' => $request->filled('edit') ? CrmScript::find($request->query('edit')) : null,
        ]);
    }

    public function store(Request $request)
    {
        CrmScript::create($this->validated($request));

        return redirect()->route('crm.templates.index')->with('success', 'Script ditambahkan.');
    }

    public function update(Request $request, CrmScript $script)
    {
        $script->update($this->validated($request));

        return redirect()->route('crm.templates.index')->with('success', 'Script diperbarui.');
    }

    public function destroy(CrmScript $script)
    {
        $script->delete();

        return redirect()->route('crm.templates.index')->with('success', 'Script dihapus.');
    }

    private function rank(string $stage): int
    {
        $i = array_search($stage, CrmScript::STAGES, true);

        return $i === false ? count(CrmScript::STAGES) : $i;
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'stage'    => ['required', 'string', 'max:50'],
            'mode'     => ['nullable', 'integer', 'min:1', 'max:999'],
            'body'     => ['required', 'string', 'max:2000'],
        ]);
        $data['stage'] = mb_strtoupper(trim($data['stage']));
        $data['title'] = $data['stage'] . (empty($data['mode']) ? '' : ' ' . $data['mode']);
        $data['is_active'] = true;

        return $data;
    }
}
