<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\WebsiteBuild\V20250429\Models;

use AlibabaCloud\Dara\Model;

class BrandKnowledgeMissing extends Model
{
    /**
     * @var string
     */
    public $missing;

    /**
     * @var string
     */
    public $suggestMaterial;
    protected $_name = [
        'missing' => 'Missing',
        'suggestMaterial' => 'SuggestMaterial',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->missing) {
            $res['Missing'] = $this->missing;
        }

        if (null !== $this->suggestMaterial) {
            $res['SuggestMaterial'] = $this->suggestMaterial;
        }

        return $res;
    }

    public function toMap($noStream = false)
    {
        return $this->toArray($noStream);
    }

    public static function fromMap($map = [])
    {
        $model = new self();
        if (isset($map['Missing'])) {
            $model->missing = $map['Missing'];
        }

        if (isset($map['SuggestMaterial'])) {
            $model->suggestMaterial = $map['SuggestMaterial'];
        }

        return $model;
    }
}
