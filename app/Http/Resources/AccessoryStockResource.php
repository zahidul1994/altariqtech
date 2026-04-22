<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Http\Resources\Json\ResourceCollection;


class AccessoryStockResource  extends ResourceCollection
{

    public function toArray(Request $request)
    {
        if ($this->ecommerce_status === 'Yes') {
            $partName = $this->partsname;
        } else {
            $names = [];
            foreach ($this->accessoryVariantsPrices as $variantPrice) {
                $names[] = $variantPrice->variant_name;
            }
            $partName = implode(', ', $names);
        }

        return [
            'id' => (int) $this->id,
            'part_name' => $partName,
            'slug' => $this->slug,
        ];
    }
}
