<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\ATS\V20261111\Models\GetSessionRunEventStreamResponseBody\event;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\ATS\V20261111\Models\GetSessionRunEventStreamResponseBody\event\snapshot\pendingInterrupt;

class snapshot extends Model
{
    /**
     * @var pendingInterrupt
     */
    public $pendingInterrupt;
    protected $_name = [
        'pendingInterrupt' => 'PendingInterrupt',
    ];

    public function validate()
    {
        if (null !== $this->pendingInterrupt) {
            $this->pendingInterrupt->validate();
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->pendingInterrupt) {
            $res['PendingInterrupt'] = null !== $this->pendingInterrupt ? $this->pendingInterrupt->toArray($noStream) : $this->pendingInterrupt;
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
        if (isset($map['PendingInterrupt'])) {
            $model->pendingInterrupt = pendingInterrupt::fromMap($map['PendingInterrupt']);
        }

        return $model;
    }
}
