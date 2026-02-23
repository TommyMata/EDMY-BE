<?php

namespace App\Http\Resources\API\v1;

use Illuminate\Http\Resources\Json\JsonResource;

class WellspringProgramPersonalStatementResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request)
    {
        return [
            'required' => $this->required,
            'desc' => $this->desc,
            'inst' => $this->handleInst($this->inst),
            'note' => $this->note,
        ];
    }

    protected function handleInst($inst)
    {
        // Check if $inst contains HTML
        if (preg_match('/<[^<]+>/', $inst)) {
            // It's an HTML string, likely containing an anchor tag

            // Use regex to find and replace the href URL in the anchor tag
            $updatedInst = preg_replace_callback(
                '/href="([^"]*)"/',
                function ($matches) {
                    // Prepend the WS_URL to the href link
                    return 'href="' . env('WS_URL') . $matches[1] . '"';
                },
                $inst
            );

            return $updatedInst;
        } else {
            // It's a plain string, just return it
            return $inst;
        }
    }
}
