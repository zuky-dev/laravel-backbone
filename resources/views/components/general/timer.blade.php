@props([
    'from' => now()->timestamp, // start timestamp
    'to' => null, // end timestamp, or null for count-up
    'format' => 'hh:mm:ss', // supported tokens: yy, mm, dd, hh, mm, ss
    'onExpire' => null,
])

<span
    x-data="{
        from: {{ $from }},
        to: {{ $to ?? 'null' }},
        format: '{{ $format }}',
        formatted: '',
        interval: null,
        onExpire: {{ $onExpire ? "$onExpire" : 'null' }},
    
        start() {
            this.stop()
            this.tick()
            this.interval = setInterval(() => this.tick(), 1000)
        },
    
        stop() {
            if (this.interval) {
                clearInterval(this.interval)
                this.interval = null
            }
        },
    
        tick() {
            const now = Math.floor(Date.now() / 1000)
            const seconds = this.to ? Math.max(this.to - now, 0) : now - this.from
    
            this.formatted = this.formatTime(seconds)
    
            if (this.to && now >= this.to) {
                console.log('here');
                this.stop()
                if (typeof this.onExpire === 'function') {
                    this.onExpire()
                } else if (typeof this.onExpire === 'string') {
                    try {
                        eval(this.onExpire)
                    } catch (e) {
                        console.warn('Timer onExpire failed:', e)
                    }
                }
            }
        },
    
        formatTime(totalSeconds) {
            const parts = {
                yy: Math.floor(totalSeconds / 31536000),
                mm: Math.floor((totalSeconds % 31536000) / 2592000),
                dd: Math.floor((totalSeconds % 2592000) / 86400),
                hh: Math.floor((totalSeconds % 86400) / 3600),
                mm: Math.floor((totalSeconds % 3600) / 60),
                ss: totalSeconds % 60,
            }
    
            let output = this.format
            Object.entries(parts).forEach(([key, val]) => {
                output = output.replace(key, String(val).padStart(2, '0'))
            })
    
            return output
        },
    }"
    x-text="formatted"
    x-init="start()"
    x-on:livewire:navigated.window="stop()"
    x-on:livewire:uninitialized.window="stop()"
    x-on:destroy="stop()"
    x-effect="start()"
></span>
