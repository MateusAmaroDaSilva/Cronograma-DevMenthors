<?php

namespace App\Http\Controllers;

use App\Models\Person;
use App\Models\Schedule;
use App\Models\SchoolClass;
use App\Models\Substitute;
use App\Services\ScheduleValidator;
use Carbon\Carbon;
use Illuminate\Http\Request;

class SubstituteController extends Controller
{
    protected ScheduleValidator $validator;

    public function __construct(ScheduleValidator $validator)
    {
        $this->validator = $validator;
    }

    /**
     * Assign a substitute
     */
    public function assign(Request $request)
    {
        try {
            $validated = $request->validate([
                'person_id' => 'required|uuid|exists:people,id',
                'day' => 'required|integer|between:0,3',
                'class_id' => 'required|string|exists:classes,id',
                'month' => 'required|integer|between:1,12',
                'year' => 'required|integer',
            ]);

            $person = Person::find($validated['person_id']);
            $schedule = Schedule::forMonth($validated['month'], $validated['year']);

            $validation = $this->validator->validateSubstitutePlacement($schedule, $person, $validated['day'], $validated['class_id']);

            if (!$validation['valid']) {
                return response()->json(['valid' => false, 'reason' => $validation['reason']], 422);
            }

            Substitute::create([
                'schedule_id' => $schedule->id,
                'class_id' => $validated['class_id'],
                'person_id' => $validated['person_id'],
                'day_index' => $validated['day'],
            ]);

            $class = SchoolClass::find($validated['class_id']);

            return response()->json([
                'valid' => true,
                'message' => 'Suplente alocado com sucesso',
                'cell_id' => 'sub-' . $class->id . '-' . $validated['day'],
                'cell_html' => $this->renderSubstituteCell($schedule, $class, $validated['day']),
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json(['valid' => false, 'reason' => $e->errors()[array_key_first($e->errors())][0] ?? 'Erro de validação'], 422);
        } catch (\Exception $e) {
            return response()->json(['valid' => false, 'reason' => $e->getMessage() ?: 'Erro ao alocar suplente'], 500);
        }
    }

    /**
     * Remove a substitute
     */
    public function remove(Request $request)
    {
        $validated = $request->validate([
            'substitute_id' => 'required|integer|exists:substitutes,id',
        ]);

        $substitute = Substitute::find($validated['substitute_id']);
        $schedule = Schedule::find($substitute->schedule_id);
        $class = SchoolClass::find($substitute->class_id);
        $day = $substitute->day_index;

        $substitute->delete();

        return response()->json([
            'success' => true,
            'message' => 'Suplente removido com sucesso',
            'cell_id' => 'sub-' . $class->id . '-' . $day,
            'cell_html' => $this->renderSubstituteCell($schedule, $class, $day),
        ]);
    }

    /**
     * Render a single substitute cell to HTML (for AJAX swaps without a full reload)
     */
    protected function renderSubstituteCell(Schedule $schedule, SchoolClass $class, int $day): string
    {
        $cellSubs = Substitute::where('schedule_id', $schedule->id)
            ->where('class_id', $class->id)
            ->where('day_index', $day)
            ->with('person')
            ->get();

        return view('schedule.partials.substitute-cell', [
            'class' => $class,
            'day' => $day,
            'cellSubs' => $cellSubs,
        ])->render();
    }
}
