<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\PaiStudio\V20220112\Models\CacheService;

use AlibabaCloud\Dara\Model;

class settings extends Model
{
    /**
     * @var bool
     */
    public $supportMetadataCache;
    protected $_name = [
        'supportMetadataCache' => 'SupportMetadataCache',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->supportMetadataCache) {
            $res['SupportMetadataCache'] = $this->supportMetadataCache;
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
        if (isset($map['SupportMetadataCache'])) {
            $model->supportMetadataCache = $map['SupportMetadataCache'];
        }

        return $model;
    }
}
