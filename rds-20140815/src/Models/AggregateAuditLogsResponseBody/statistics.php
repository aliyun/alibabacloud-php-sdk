<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Rds\V20140815\Models\AggregateAuditLogsResponseBody;

use AlibabaCloud\Dara\Model;

class statistics extends Model
{
    /**
     * @var int
     */
    public $elapsedMillis;

    /**
     * @var int
     */
    public $returnedRows;

    /**
     * @var int
     */
    public $scannedBytes;

    /**
     * @var int
     */
    public $scannedRows;
    protected $_name = [
        'elapsedMillis' => 'ElapsedMillis',
        'returnedRows' => 'ReturnedRows',
        'scannedBytes' => 'ScannedBytes',
        'scannedRows' => 'ScannedRows',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->elapsedMillis) {
            $res['ElapsedMillis'] = $this->elapsedMillis;
        }

        if (null !== $this->returnedRows) {
            $res['ReturnedRows'] = $this->returnedRows;
        }

        if (null !== $this->scannedBytes) {
            $res['ScannedBytes'] = $this->scannedBytes;
        }

        if (null !== $this->scannedRows) {
            $res['ScannedRows'] = $this->scannedRows;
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
        if (isset($map['ElapsedMillis'])) {
            $model->elapsedMillis = $map['ElapsedMillis'];
        }

        if (isset($map['ReturnedRows'])) {
            $model->returnedRows = $map['ReturnedRows'];
        }

        if (isset($map['ScannedBytes'])) {
            $model->scannedBytes = $map['ScannedBytes'];
        }

        if (isset($map['ScannedRows'])) {
            $model->scannedRows = $map['ScannedRows'];
        }

        return $model;
    }
}
