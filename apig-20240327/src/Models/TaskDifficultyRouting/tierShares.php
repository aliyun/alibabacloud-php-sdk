<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\APIG\V20240327\Models\TaskDifficultyRouting;

use AlibabaCloud\Dara\Model;

class tierShares extends Model
{
    /**
     * @var int
     */
    public $economy;

    /**
     * @var int
     */
    public $premium;

    /**
     * @var int
     */
    public $standard;
    protected $_name = [
        'economy' => 'economy',
        'premium' => 'premium',
        'standard' => 'standard',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->economy) {
            $res['economy'] = $this->economy;
        }

        if (null !== $this->premium) {
            $res['premium'] = $this->premium;
        }

        if (null !== $this->standard) {
            $res['standard'] = $this->standard;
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
        if (isset($map['economy'])) {
            $model->economy = $map['economy'];
        }

        if (isset($map['premium'])) {
            $model->premium = $map['premium'];
        }

        if (isset($map['standard'])) {
            $model->standard = $map['standard'];
        }

        return $model;
    }
}
