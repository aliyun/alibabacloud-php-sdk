<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\AirticketOpen\V20230117\Models\TravelokaHotelOperationV2ResponseBody\data;

use AlibabaCloud\Dara\Model;

class errors extends Model
{
    /**
     * @var string
     */
    public $errorId;

    /**
     * @var string
     */
    public $errorMessage;

    /**
     * @var string
     */
    public $errorStatus;
    protected $_name = [
        'errorId' => 'errorId',
        'errorMessage' => 'errorMessage',
        'errorStatus' => 'errorStatus',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->errorId) {
            $res['errorId'] = $this->errorId;
        }

        if (null !== $this->errorMessage) {
            $res['errorMessage'] = $this->errorMessage;
        }

        if (null !== $this->errorStatus) {
            $res['errorStatus'] = $this->errorStatus;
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
        if (isset($map['errorId'])) {
            $model->errorId = $map['errorId'];
        }

        if (isset($map['errorMessage'])) {
            $model->errorMessage = $map['errorMessage'];
        }

        if (isset($map['errorStatus'])) {
            $model->errorStatus = $map['errorStatus'];
        }

        return $model;
    }
}
