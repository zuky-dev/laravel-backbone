<ul class="list-group list-group-flush">
    <li class="list-group-item">
        <i class="bi bi-git"></i> {{ $git }}
    </li>
    <li class="list-group-item">
        @switch($properties['execution']['type'])
            @case(App\Core\Constants\Admin\Logs\ExecutionContextConstants::TYPE_LIVEWIRE)
                <i class="bi bi-activity"></i>
            @break

            @case(App\Core\Constants\Admin\Logs\ExecutionContextConstants::TYPE_CONTROLLER)
                <i class="bi bi-person-lines-fill"></i>
            @break

            @case(App\Core\Constants\Admin\Logs\ExecutionContextConstants::TYPE_COMMAND)
                <i class="bi bi-terminal"></i>
            @break

            @case(App\Core\Constants\Admin\Logs\ExecutionContextConstants::TYPE_JOB)
                <i class="bi bi-gear-wide"></i>
            @break

            @default
                <i class="bi bi-question-diamond"></i>
        @endswitch

        {{ $properties['execution']['action'] }}
    </li>
</ul>
