<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\Support\HtmlString;
use Illuminate\View\Component;

class Alert extends Component
{
    public $type;
    // public $message;
    public $dismissible;

    protected $types = [
        'info',
        'success',
        'danger',
        'primary',
        'warning'
    ];
    /**
     * Create a new component instance.
     */
    public function __construct(string $type = 'info', $dismissible = false)
    {
        $this->type = $type;
        // $this->message = $message; //* Commented Due to Slots
        $this->dismissible = $dismissible;
    }
    public function validType()
    {
        return in_array($this->type, $this->types) ? $this->type : 'info';
    }

    public function link($text, $target = "#")
    {
        return new HtmlString('<a href="' . $target . '" class="alert-link">' . $text . '</a>.');
    }
    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.alert');


        // !! Inline Component !!
        // return <<<'blade'
        //     {{-- ! Slot Components --}}
        //     <div {{ $attributes->class(['alert-dismissible fade show' => $dismissible])->merge(['class' => 'alert alert-'.$validType,
        //     'role' => $attributes->prepends('alert') ]) }} >
        //         @isset($title)
        //             <h4 {{ $title->attributes->class(['alert-heading']) }} >{{ $title }}</h4>
        //             <hr>     
        //         @endisset

        //         @if ($slot->isEmpty())
        //             <p>This is default text if slot is empty</p>
        //         @else
        //             {{ $slot }}
        //         @endif

        //         @if ($dismissible)
        //             <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        //         @endif
        //     </div>
        // blade;
    }
}
