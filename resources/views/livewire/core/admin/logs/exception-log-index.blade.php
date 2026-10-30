<div>
    <h1>{{ __('admin/logs.exceptions.index.title') }}</h1>
    <x-dashboard.cards.datatable
        :items="$models"
        :columns="$columns"
        :search="true"
        :filters="$filters"
    />
</div>
