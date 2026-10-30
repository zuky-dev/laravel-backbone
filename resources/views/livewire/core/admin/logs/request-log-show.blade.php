<x-dashboard.bootstrap.modal
    :title="__('admin/logs.access-logs.show.title') . ' ' . $requestLog->reference"
    :index="$index"
    classes="modal-xl modal-dialog-scrollable"
>
    <div class="font-monospace">
        <div class="row">
            <div class="col-10">
                <div class="fs-3">{{ $requestLog->method }}[{{ $requestLog->responseStatus }}] {{ $requestLog->uri }}
                </div>
            </div>
            <div class="col-2 d-flex flex-column align-items-end">
                <a
                    href="{{ route('admin.logs.request-log.download', $requestLog->uuid) }}"
                    class="btn btn-info"
                    target="_blank"
                    download
                >
                    <i class="bi bi-file-earmark-arrow-down-fill me-2"></i>
                    {{ __('admin/logs.access-logs.show.download') }}
                </a>
            </div>

            <div class="nav d-flex mb-2 mt-5">
                <button
                    type="button"
                    class="nav-link btn btn-light flex-fill me-1 py-3"
                    data-bs-toggle="pill"
                    id="log-info-tab"
                    data-bs-target="#log-info"
                >
                    <i class="bi bi-info-circle me-2"></i>
                    <span>{{ __('admin/logs.access-logs.show.info.title') }}</span>
                </button>
                <button
                    type="button"
                    class="nav-link btn btn-light flex-fill active ms-1 py-3"
                    data-bs-toggle="pill"
                    id="log-request-tab"
                    data-bs-target="#log-request"
                >
                    <i class="bi bi-database-fill-gear me-2"></i>
                    <span>{{ __('admin/logs.access-logs.show.request.title') }}</span>
                </button>
            </div>
            <div class="tab-content">
                <div
                    class="tab-pane fade"
                    id="log-info"
                    role="tabpanel"
                    aria-labelledby="log-info-tab"
                >
                    <ul class="list-group list-group-flush font-monospace">
                        <li class="list-group-item">
                            <div class="row">
                                <div class="col-2">{{ __('admin/logs.access-logs.show.info.time') }}:</div>
                                <div class="col-10">{{ $requestLog->createdAt }}</div>
                            </div>
                        </li>
                        <li class="list-group-item">
                            <div class="row">
                                <div class="col-2">{{ __('admin/logs.access-logs.show.info.git') }}:</div>
                                <div class="col-10">{{ $requestLog->projectGitString }}</div>
                            </div>
                        </li>
                        <li class="list-group-item">
                            <div class="row">
                                <div class="col-2">{{ __('admin/logs.access-logs.show.info.env') }}:</div>
                                <div class="col-10 text-uppercase">{{ $requestLog->projectEnviroment->env }}</div>
                            </div>
                        </li>
                        <li class="list-group-item">
                            <div class="row">
                                <div class="col-2">{{ __('admin/logs.access-logs.show.info.debug') }}:</div>
                                <div class="col-10">
                                    @if ($requestLog->projectEnviroment->debug)
                                        <i class="bi bi-check-square-fill text-success"></i>
                                    @else
                                        <i class="bi bi-x-square-fill text-danger"></i>
                                    @endif
                                </div>
                            </div>
                        </li>
                    </ul>
                </div>
                <div
                    class="tab-pane fade show active"
                    id="log-request"
                    role="tabpanel"
                    aria-labelledby="log-request-tab"
                >
                    <ul class="list-group list-group-flush font-monospace">
                        <li class="list-group-item">
                            <div class="row">
                                <div class="col-2">{{ __('admin/logs.access-logs.show.request.ip-address') }}:</div>
                                <div class="col-10">{{ $requestLog->ipAddress }}</div>
                            </div>
                        </li>
                        @if (isset($requestLog->auth))
                            <li class="list-group-item">
                                <div class="row">
                                    <div class="col-2">{{ __('admin/logs.access-logs.show.request.user.title') }}:
                                    </div>
                                    <div class="col-10">
                                        @if ($requestLog->auth->isLogged)
                                            <ul class="list-group list-group-flush">
                                                <li class="list-group-item">
                                                    <div class="row">
                                                        <div class="col-2">
                                                            {{ __('admin/logs.access-logs.show.request.user.model') }}:
                                                        </div>
                                                        <div class="col-10">
                                                            {{ $requestLog->auth->userClass }}:{{ $requestLog->auth->user->id }}
                                                        </div>
                                                    </div>
                                                </li>
                                                <li class="list-group-item">
                                                    <div class="row">
                                                        <div class="col-2">
                                                            {{ __('admin/logs.access-logs.show.request.user.name') }}:
                                                        </div>
                                                        <div class="col-10">
                                                            {{ $requestLog->auth->user->name }}</div>
                                                    </div>
                                                </li>
                                                <li class="list-group-item">
                                                    <div class="row">
                                                        <div class="col-2">
                                                            {{ __('admin/logs.access-logs.show.request.user.email') }}:
                                                        </div>
                                                        <div class="col-10">
                                                            {{ $requestLog->auth->user->email }}
                                                        </div>
                                                    </div>
                                                </li>
                                            </ul>
                                        @else
                                            {{ __('admin/logs.access-logs.show.request.user.not-logged') }}
                                        @endif
                                    </div>
                                </div>
                            </li>
                        @endif
                        <li class="list-group-item">
                            <div class="row">
                                <div class="col-2">{{ __('admin/logs.access-logs.show.request.payload') }}:</div>
                                <div class="col-10">
                                    <pre>{{ json_encode($requestLog->payload, JSON_PRETTY_PRINT) }}</pre>
                                </div>
                            </div>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</x-dashboard.bootstrap.modal>
