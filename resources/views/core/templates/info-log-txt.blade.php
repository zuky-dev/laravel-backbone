{{ str_pad('Log', 20) }}#{{ $infoLog->reference }}

--------------------------------------------------------------------------------------------------------------------------------

{{ str_pad('Created at:', 20) }}{{ $infoLog->createdAt }}
{{ str_pad('Thrown on commit:', 20) }}{{ $infoLog->projectGitString }}

{{ str_pad('ENV:', 20) }}{{ $infoLog->projectEnviroment->env }}
{{ str_pad('DEBUG:', 20) }}{{ $infoLog->projectEnviroment->debug ? 'yes' : 'no' }}

{{ str_pad('Message:', 20) }}{!! $infoLog->message !!}
{{ str_pad('Severity:', 20) }}{{ $infoLog->level }}

--------------------------------------------------------------------------------------------------------------------------------
@if (isset($infoLog->requestLog))
REQUEST:

{{ str_pad('Method:', 20) }}{{ $infoLog->requestLog->method }}
{{ str_pad('Uri:', 20) }}{{ $infoLog->requestLog->uri }}
@if (isset($infoLog->auth))
@if ($infoLog->auth->isLogged)
{{ str_pad('User:', 20) }}{{ $infoLog->auth->userClass }}:{{ $infoLog->auth->user->id }}
{{ str_pad('', 20) }}{{ $infoLog->auth->user->name }}
{{ str_pad('', 20) }}{{ $infoLog->auth->user->email }}
@else
{{ str_pad('User:', 20) }}NOT LOGGED
@endif
@endif
Payload:
{!! json_encode($infoLog->requestLog->payload, JSON_PRETTY_PRINT) !!}
@endif
