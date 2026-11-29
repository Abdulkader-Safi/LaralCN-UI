<x-ui.stepper :steps="['Account', 'Billing', 'Confirm']" :current="2" />

{{-- With descriptions, links back to finished steps, vertical. --}}
<x-ui.stepper orientation="vertical" :current="$step" :steps="[
    ['title' => 'Account', 'description' => 'Your details', 'href' => route('signup', ['step' => 1])],
    ['title' => 'Billing', 'description' => 'Plan and card', 'href' => route('signup', ['step' => 2])],
    ['title' => 'Confirm', 'description' => 'Review and finish'],
]" />

{{-- A failed step, plus translated screen-reader labels. --}}
<x-ui.stepper :steps="['Upload', 'Validate', 'Import']" :current="2" :error="2"
    :labels="['complete' => 'مكتمل', 'current' => 'الحالي', 'upcoming' => 'قادم', 'error' => 'خطأ']" />

{{-- The controller owns the step. No JavaScript involved:

    public function show(Request $request)
    {
        $step = min(max((int) $request->query('step', 1), 1), 3);

        return view('signup', ['step' => $step]);
    }

    public function store(Request $request)
    {
        // validate the current step, then move on
        return redirect()->route('signup', ['step' => $request->integer('step') + 1]);
    }
--}}
