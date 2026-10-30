{{ str_pad('Exception', 20) }}#{{ $exceptionLog->reference }}

--------------------------------------------------------------------------------------------------------------------------------

{{ str_pad('Thrown at:', 20) }}{{ $exceptionLog->createdAt }}
{{ str_pad('Thrown on commit:', 20) }}{{ $exceptionLog->projectGitString }}

{{ str_pad('ENV:', 20) }}{{ $exceptionLog->projectEnviroment->env }}
{{ str_pad('DEBUG:', 20) }}{{ $exceptionLog->projectEnviroment->debug ? 'yes' : 'no' }}

{{ str_pad('Message:', 20) }}{!! $exceptionLog->message !!}
{{ str_pad('Thrown in file:', 20) }}{{ str_replace(base_path(), '', $exceptionLog->file) }}({{ $exceptionLog->line }})

--------------------------------------------------------------------------------------------------------------------------------
@if (isset($exceptionLog->requestLog))
REQUEST:

{{ str_pad('Method:', 20) }}{{ $exceptionLog->requestLog->metod }}
{{ str_pad('Uri:', 20) }}{{ $exceptionLog->requestLog->uri }}
@if (isset($exceptionLog->auth))
@if ($exceptionLog->auth->isLogged)
{{ str_pad('User:', 20) }}{{ $exceptionLog->auth->userClass }}:{{ $exceptionLog->auth->user->id }}
{{ str_pad('', 20) }}{{ $exceptionLog->auth->user->name }}
{{ str_pad('', 20) }}{{ $exceptionLog->auth->user->email }}
@else
{{ str_pad('User:', 20) }}NOT LOGGED
@endif
@endif
Payload:
{!! json_encode($exceptionLog->requestLog->payload, JSON_PRETTY_PRINT) !!}

--------------------------------------------------------------------------------------------------------------------------------
@endif

TRACE:
@foreach ($exceptionLog->trace as $index => $traceItem)
{{ str_pad("#$index:", 20) }}{{ str_replace(base_path(), '', $traceItem['file'] ?? '') }}:{{ $traceItem['line'] ?? '' }}
@endforeach

--------------------------------------------------------------------------------------------------------------------------------

PREVIEW:
@foreach ($exceptionLog->linePreview as $index => $line)
{!! str_pad("#$index:" . ($index == $exceptionLog->line ? ' >>' : ''), 20) !!}{!! $line !!}
@endforeach
