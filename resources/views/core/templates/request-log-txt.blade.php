{{ str_pad('Access Log', 20) }}#{{ $log->reference }}

--------------------------------------------------------------------------------------------------------------------------------

{{ str_pad('Created at:', 20) }}{{ $log->createdAt }}
{{ str_pad('Created on commit:', 20) }}{{ $log->projectGitString }}

{{ str_pad('ENV:', 20) }}{{ $log->projectEnviroment->env }}
{{ str_pad('DEBUG:', 20) }}{{ $log->projectEnviroment->debug ? 'yes' : 'no' }}

--------------------------------------------------------------------------------------------------------------------------------

REQUEST:

{{ str_pad('Method:', 20) }}{{ $log->method }}
{{ str_pad('Uri:', 20) }}{{ $log->uri }}
{{ str_pad('Code:', 20) }}{{ $log->responeStatus }}
{{ str_pad('IP Address:', 20) }}{{ $log->ipAddress }}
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
{!! json_encode($log->payload, JSON_PRETTY_PRINT) !!}
