<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Wafopenapi\V20211001\Models\CreatePostpaidInstanceRequest;

use AlibabaCloud\Dara\Model;

class saleSpec extends Model
{
    /**
     * @var bool
     */
    public $logService;

    /**
     * @var float
     */
    public $logStorage;
    protected $_name = [
        'logService' => 'LogService',
        'logStorage' => 'LogStorage',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->logService) {
            $res['LogService'] = $this->logService;
        }

        if (null !== $this->logStorage) {
            $res['LogStorage'] = $this->logStorage;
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
        if (isset($map['LogService'])) {
            $model->logService = $map['LogService'];
        }

        if (isset($map['LogStorage'])) {
            $model->logStorage = $map['LogStorage'];
        }

        return $model;
    }
}
