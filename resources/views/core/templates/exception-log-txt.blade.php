{{ str_pad('Exception', 20) }}#{{ $log->reference }}

--------------------------------------------------------------------------------------------------------------------------------

{{ str_pad('Thrown at:', 20) }}{{ $log->createdAt }}
{{ str_pad('Thrown on commit:', 20) }}{{ $log->projectGitString }}

{{ str_pad('ENV:', 20) }}{{ $log->projectEnviroment->env }}
{{ str_pad('DEBUG:', 20) }}{{ $log->projectEnviroment->debug ? 'yes' : 'no' }}

{{ str_pad('Message:', 20) }}{!! $log->message !!}
{{ str_pad('Thrown in file:', 20) }}{{ str_replace(base_path(), '', $log->file) }}({{ $log->line }})

--------------------------------------------------------------------------------------------------------------------------------
@if (isset($log->requestLog))
    REQUEST:

    {{ str_pad('Method:', 20) }}{{ $log->requestLog->metod }}
    {{ str_pad('Uri:', 20) }}{{ $log->requestLog->uri }}
    @if (isset($log->auth))
        @if ($log->auth->isLogged)
            {{ str_pad('User:', 20) }}{{ $log->auth->userClass }}:{{ $log->auth->user->id }}
            {{ str_pad('', 20) }}{{ $log->auth->user->name }}
            {{ str_pad('', 20) }}{{ $log->auth->user->email }}
        @else
            {{ str_pad('User:', 20) }}NOT LOGGED
        @endif
    @endif
    Payload:
    {!! json_encode($log->requestLog->payload, JSON_PRETTY_PRINT) !!}

    --------------------------------------------------------------------------------------------------------------------------------
@endif

TRACE:
@foreach ($log->trace as $index => $traceItem)
    {{ str_pad("#$index:", 20) }}{{ str_replace(base_path(), '', $traceItem['file'] ?? '') }}:{{ $traceItem['line'] ?? '' }}
@endforeach

--------------------------------------------------------------------------------------------------------------------------------

PREVIEW:
@foreach ($log->linePreview as $index => $line)
    {!! str_pad("#$index:" . ($index == $log->line ? ' >>' : ''), 20) !!}{!! $line !!}
@endforeach
