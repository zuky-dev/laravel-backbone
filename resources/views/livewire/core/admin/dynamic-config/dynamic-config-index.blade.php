<div>
    <x-dashboard.cards.datatable
        :items="$models"
        :columns="$columns"
        :search="true"
        :title="__('admin/developer.dynamic-config.index.title')"
    />
</div>
