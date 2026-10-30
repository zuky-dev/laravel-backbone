{{ str_pad('Access Log', 20) }}#{{ $requestLog->reference }}

--------------------------------------------------------------------------------------------------------------------------------

{{ str_pad('Created at:', 20) }}{{ $requestLog->createdAt }}
{{ str_pad('Created on commit:', 20) }}{{ $requestLog->projectGitString }}

{{ str_pad('ENV:', 20) }}{{ $requestLog->projectEnviroment->env }}
{{ str_pad('DEBUG:', 20) }}{{ $requestLog->projectEnviroment->debug ? 'yes' : 'no' }}

--------------------------------------------------------------------------------------------------------------------------------

REQUEST:

{{ str_pad('Method:', 20) }}{{ $requestLog->method }}
{{ str_pad('Uri:', 20) }}{{ $requestLog->uri }}
{{ str_pad('Code:', 20) }}{{ $requestLog->responeStatus }}
{{ str_pad('IP Address:', 20) }}{{ $requestLog->ipAddress }}
@if (isset($requestLog->auth))
@if ($requestLog->auth->isLogged)
{{ str_pad('User:', 20) }}{{ $requestLog->auth->userClass }}:{{ $requestLog->auth->user->id }}
{{ str_pad('', 20) }}{{ $requestLog->auth->user->name }}
{{ str_pad('', 20) }}{{ $requestLog->auth->user->email }}
@else
{{ str_pad('User:', 20) }}NOT LOGGED
@endif
@endif
Payload:
{!! json_encode($requestLog->payload, JSON_PRETTY_PRINT) !!}
