<x-dashboard.bootstrap.modal
    :title="__('admin/logs.info-logs.show.title') . ' ' . $infoLog->reference"
    :index="$index"
    classes="modal-xl modal-dialog-scrollable"
>
    <div class="font-monospace">
        <div class="row">
            <div class="col-10">
                <div class="fs-3">{{ $infoLog->message }}</div>
                <div class="d-flex justify-content-start align-items-center mt-3">
                    <div class="d-flex justify-content-start me-3">
                        @include('core.admin.telescope.partials.severity-column', [
                            'severity' => $infoLog->severity,
                            'color' => $infoLog->colorClass,
                        ])
                    </div>
                    <div class="text-uppercase fw-bold text-{{ $infoLog->colorClass }}">{{ $infoLog->level }}</div>
                </div>
            </div>
            <div class="col-2 d-flex flex-column align-items-end">
                <a
                    href="{{ route('admin.logs.info-log.download', $infoLog->uuid) }}"
                    class="btn btn-info"
                    target="_blank"
                    download
                >
                    <i class="bi bi-file-earmark-arrow-down-fill me-2"></i>
                    {{ __('admin/logs.info-logs.show.download') }}
                </a>
            </div>

            <div class="nav d-flex mb-2 mt-5">
                <button
                    type="button"
                    class="nav-link btn btn-light flex-fill active me-1 py-3"
                    data-bs-toggle="pill"
                    id="log-info-tab"
                    data-bs-target="#log-info"
                >
                    <i class="bi bi-info-circle me-2"></i>
                    <span>{{ __('admin/logs.info-logs.show.info.title') }}</span>
                </button>
                @if (isset($infoLog->requestLog))
                    <button
                        type="button"
                        class="nav-link btn btn-light flex-fill ms-1 py-3"
                        data-bs-toggle="pill"
                        id="log-request-tab"
                        data-bs-target="#log-request"
                    >
                        <i class="bi bi-database-fill-gear me-2"></i>
                        <span>{{ __('admin/logs.info-logs.show.request.title') }}</span>
                    </button>
                @endif
            </div>
            <div class="tab-content">
                <div
                    class="tab-pane fade show active"
                    id="log-info"
                    role="tabpanel"
                    aria-labelledby="log-info-tab"
                >
                    <ul class="list-group list-group-flush font-monospace">
                        <li class="list-group-item">
                            <div class="row">
                                <div class="col-2">{{ __('admin/logs.info-logs.show.info.time') }}:</div>
                                <div class="col-10">{{ $infoLog->createdAt }}</div>
                            </div>
                        </li>
                        <li class="list-group-item">
                            <div class="row">
                                <div class="col-2">{{ __('admin/logs.info-logs.show.info.git') }}:</div>
                                <div class="col-10">{{ $infoLog->projectGitString }}</div>
                            </div>
                        </li>
                        <li class="list-group-item">
                            <div class="row">
                                <div class="col-2">{{ __('admin/logs.info-logs.show.info.env') }}:</div>
                                <div class="col-10 text-uppercase">{{ $infoLog->projectEnviroment->env }}</div>
                            </div>
                        </li>
                        <li class="list-group-item">
                            <div class="row">
                                <div class="col-2">{{ __('admin/logs.info-logs.show.info.debug') }}:</div>
                                <div class="col-10">
                                    @if ($infoLog->projectEnviroment->debug)
                                        <i class="bi bi-check-square-fill text-success"></i>
                                    @else
                                        <i class="bi bi-x-square-fill text-danger"></i>
                                    @endif
                                </div>
                            </div>
                        </li>
                    </ul>
                </div>
                @if (isset($infoLog->requestLog))
                    <div
                        class="tab-pane fade"
                        id="log-request"
                        role="tabpanel"
                        aria-labelledby="log-request-tab"
                    >
                        <ul class="list-group list-group-flush font-monospace">
                            <li class="list-group-item">
                                <div class="row">
                                    <div class="col-2">{{ __('admin/logs.info-logs.show.request.method') }}:
                                    </div>
                                    <div class="col-10">{{ $infoLog->requestLog->method }}</div>
                                </div>
                            </li>
                            <li class="list-group-item">
                                <div class="row">
                                    <div class="col-2">{{ __('admin/logs.info-logs.show.request.uri') }}:</div>
                                    <div class="col-10">{{ $infoLog->requestLog->uri }}</div>
                                </div>
                            </li>
                            @if (isset($infoLog->auth))
                                <li class="list-group-item">
                                    <div class="row">
                                        <div class="col-2">{{ __('admin/logs.info-logs.show.request.user.title') }}:
                                        </div>
                                        <div class="col-10">
                                            @if ($infoLog->auth->isLogged)
                                                <ul class="list-group list-group-flush">
                                                    <li class="list-group-item">
                                                        <div class="row">
                                                            <div class="col-2">
                                                                {{ __('admin/logs.info-logs.show.request.user.model') }}:
                                                            </div>
                                                            <div class="col-10">
                                                                {{ $infoLog->auth->userClass }}:{{ $infoLog->auth->user->id }}
                                                            </div>
                                                        </div>
                                                    </li>
                                                    <li class="list-group-item">
                                                        <div class="row">
                                                            <div class="col-2">
                                                                {{ __('admin/logs.info-logs.show.request.user.name') }}:
                                                            </div>
                                                            <div class="col-10">
                                                                {{ $infoLog->auth->user->name }}</div>
                                                        </div>
                                                    </li>
                                                    <li class="list-group-item">
                                                        <div class="row">
                                                            <div class="col-2">
                                                                {{ __('admin/logs.info-logs.show.request.user.email') }}:
                                                            </div>
                                                            <div class="col-10">
                                                                {{ $infoLog->auth->user->email }}
                                                            </div>
                                                        </div>
                                                    </li>
                                                </ul>
                                            @else
                                                {{ __('admin/logs.info-logs.show.request.user.not-logged') }}
                                            @endif
                                        </div>
                                    </div>
                                </li>
                            @endif
                            <li class="list-group-item">
                                <div class="row">
                                    <div class="col-2">{{ __('admin/logs.info-logs.show.request.payload') }}:</div>
                                    <div class="col-10">
                                        <pre>{{ json_encode($infoLog->requestLog->payload, JSON_PRETTY_PRINT) }}</pre>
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
