<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Cms\V20240330\Models\CreateManagedCollectorResponseBody;

use AlibabaCloud\Dara\Model;

class validation extends Model
{
    /**
     * @var bool
     */
    public $listenersChange;

    /**
     * @var bool
     */
    public $podReplacement;

    /**
     * @var bool
     */
    public $valid;
    protected $_name = [
        'listenersChange' => 'listenersChange',
        'podReplacement' => 'podReplacement',
        'valid' => 'valid',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->listenersChange) {
            $res['listenersChange'] = $this->listenersChange;
        }

        if (null !== $this->podReplacement) {
            $res['podReplacement'] = $this->podReplacement;
        }

        if (null !== $this->valid) {
            $res['valid'] = $this->valid;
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
        if (isset($map['listenersChange'])) {
            $model->listenersChange = $map['listenersChange'];
        }

        if (isset($map['podReplacement'])) {
            $model->podReplacement = $map['podReplacement'];
        }

        if (isset($map['valid'])) {
            $model->valid = $map['valid'];
        }

        return $model;
    }
}
