<x-dashboard.bootstrap.modal
    :title="__('admin/logs.exceptions.show.title') . ' ' . $exceptionLog->reference"
    :index="$index"
    classes="modal-xl modal-dialog-scrollable"
>
    <div class="font-monospace">
        <div class="row">
            <div class="col-10">
                <div class="fs-3">{{ $exceptionLog->message }}</div>
                <div class="text-danger mt-3">
                    {{ str_replace(base_path(), '', $exceptionLog->file) }}: {{ $exceptionLog->line }}
                </div>
            </div>
            <div class="col-2 d-flex flex-column align-items-end">
                <a
                    href="{{ route('admin.logs.exception-log.download', $exceptionLog->uuid) }}"
                    class="btn btn-info"
                    target="_blank"
                    download
                >
                    <i class="bi bi-file-earmark-arrow-down-fill me-2"></i>
                    {{ __('admin/logs.exceptions.show.download') }}
                </a>
            </div>

            <div class="nav d-flex mb-2 mt-5">
                <button
                    type="button"
                    class="nav-link btn btn-light flex-fill me-1 py-3"
                    data-bs-toggle="pill"
                    id="log-location-tab"
                    data-bs-target="#log-location"
                >
                    <i class="bi bi-crosshair me-2"></i>
                    <span>{{ __('admin/logs.exceptions.show.location.title') }}</span>
                </button>
                <button
                    type="button"
                    class="nav-link btn btn-light flex-fill active me-1 py-3"
                    data-bs-toggle="pill"
                    id="log-trace-tab"
                    data-bs-target="#log-trace"
                >
                    <i class="bi bi-stack me-2"></i>
                    <span>{{ __('admin/logs.exceptions.show.trace.title') }}</span>
                </button>
                <button
                    type="button"
                    class="nav-link btn btn-light flex-fill me-1 py-3"
                    data-bs-toggle="pill"
                    id="log-info-tab"
                    data-bs-target="#log-info"
                >
                    <i class="bi bi-info-circle me-2"></i>
                    <span>{{ __('admin/logs.exceptions.show.info.title') }}</span>
                </button>
                @if (isset($exceptionLog->requestLog))
                    <button
                        type="button"
                        class="nav-link btn btn-light flex-fill ms-1 py-3"
                        data-bs-toggle="pill"
                        id="log-request-tab"
                        data-bs-target="#log-request"
                    >
                        <i class="bi bi-database-fill-gear me-2"></i>
                        <span>{{ __('admin/logs.exceptions.show.request.title') }}</span>
                    </button>
                @endif
            </div>
            <div class="tab-content">
                <div
                    class="tab-pane fade"
                    id="log-location"
                    role="tabpanel"
                    aria-labelledby="log-location-tab"
                >
                    <ul class="list-group list-group-flush font-monospace">
                        @foreach ($exceptionLog->linePreview as $i => $line)
                            <li class="list-group-item {{ $i == $exceptionLog->line ? 'text-danger' : '' }} py-0">
                                <div class="row">
                                    <div class="col-2">
                                        #{{ $i }}:
                                    </div>
                                    <div class="col-10">
                                        <pre class="mb-0">{{ $line }}</pre>
                                    </div>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                </div>
                <div
                    class="tab-pane fade show active"
                    id="log-trace"
                    role="tabpanel"
                    aria-labelledby="log-trace-tab"
                >
                    <ul class="list-group list-group-flush font-monospace">
                        @foreach ($exceptionLog->trace as $i => $traceItem)
                            <li class="list-group-item">
                                #{{ $i }}: {{ str_replace(base_path(), '', $traceItem['file'] ?? '') }}:
                                {{ $traceItem['line'] ?? '' }}
                            </li>
                        @endforeach
                    </ul>
                </div>
                <div
                    class="tab-pane fade"
                    id="log-info"
                    role="tabpanel"
                    aria-labelledby="log-info-tab"
                >
                    <ul class="list-group list-group-flush font-monospace">
                        <li class="list-group-item">
                            <div class="row">
                                <div class="col-2">{{ __('admin/logs.exceptions.show.info.time') }}:</div>
                                <div class="col-10">{{ $exceptionLog->createdAt }}</div>
                            </div>
                        </li>
                        <li class="list-group-item">
                            <div class="row">
                                <div class="col-2">{{ __('admin/logs.exceptions.show.info.git') }}:</div>
                                <div class="col-10">{{ $exceptionLog->projectGitString }}</div>
                            </div>
                        </li>
                        <li class="list-group-item">
                            <div class="row">
                                <div class="col-2">{{ __('admin/logs.exceptions.show.info.env') }}:</div>
                                <div class="col-10 text-uppercase">{{ $exceptionLog->projectEnviroment->env }}</div>
                            </div>
                        </li>
                        <li class="list-group-item">
                            <div class="row">
                                <div class="col-2">{{ __('admin/logs.exceptions.show.info.debug') }}:</div>
                                <div class="col-10">
                                    @if ($exceptionLog->projectEnviroment->debug)
                                        <i class="bi bi-check-square-fill text-success"></i>
                                    @else
                                        <i class="bi bi-x-square-fill text-danger"></i>
                                    @endif
                                </div>
                            </div>
                        </li>
                    </ul>
                </div>
                @if (isset($exceptionLog->requestLog))
                    <div
                        class="tab-pane fade"
                        id="log-request"
                        role="tabpanel"
                        aria-labelledby="log-request-tab"
                    >
                        <ul class="list-group list-group-flush font-monospace">
                            <li class="list-group-item">
                                <div class="row">
                                    <div class="col-2">{{ __('admin/logs.exceptions.show.request.method') }}:
                                    </div>
                                    <div class="col-10">{{ $exceptionLog->requestLog->method }}</div>
                                </div>
                            </li>
                            <li class="list-group-item">
                                <div class="row">
                                    <div class="col-2">{{ __('admin/logs.exceptions.show.request.uri') }}:</div>
                                    <div class="col-10">{{ $exceptionLog->requestLog->uri }}</div>
                                </div>
                            </li>
                            @if (isset($exceptionLog->auth))
                                <li class="list-group-item">
                                    <div class="row">
                                        <div class="col-2">{{ __('admin/logs.exceptions.show.request.user.title') }}:
                                        </div>
                                        <div class="col-10">
                                            @if ($exceptionLog->auth->isLogged)
                                                <ul class="list-group list-group-flush">
                                                    <li class="list-group-item">
                                                        <div class="row">
                                                            <div class="col-2">
                                                                {{ __('admin/logs.exceptions.show.request.user.model') }}:
                                                            </div>
                                                            <div class="col-10">
                                                                {{ $exceptionLog->auth->userClass }}:{{ $exceptionLog->auth->user->id }}
                                                            </div>
                                                        </div>
                                                    </li>
                                                    <li class="list-group-item">
                                                        <div class="row">
                                                            <div class="col-2">
                                                                {{ __('admin/logs.exceptions.show.request.user.name') }}:
                                                            </div>
                                                            <div class="col-10">
                                                                {{ $exceptionLog->auth->user->name }}</div>
                                                        </div>
                                                    </li>
                                                    <li class="list-group-item">
                                                        <div class="row">
                                                            <div class="col-2">
                                                                {{ __('admin/logs.exceptions.show.request.user.email') }}:
                                                            </div>
                                                            <div class="col-10">
                                                                {{ $exceptionLog->auth->user->email }}
                                                            </div>
                                                        </div>
                                                    </li>
                                                </ul>
                                            @else
                                                {{ __('admin/logs.exceptions.show.request.user.not-logged') }}
                                            @endif
                                        </div>
                                    </div>
                                </li>
                            @endif
                            <li class="list-group-item">
                                <div class="row">
                                    <div class="col-2">{{ __('admin/logs.exceptions.show.request.payload') }}:</div>
                                    <div class="col-10">
                                        <pre>{{ json_encode($exceptionLog->requestLog->payload, JSON_PRETTY_PRINT) }}</pre>
                                    </div>
                                </div>
                            </li>
                        </ul>
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-dashboard.bootstrap.modal>
