@for ($i = 0; $i < \App\Core\Constants\Admin\Logs\LogConstants::MAX_SEVERITY; $i++)
    <i class="severity-box {{ $i < $severity ? 'bg-' . $color : 'bg-secondary' }} me-1 rounded"></i>
@endfor
