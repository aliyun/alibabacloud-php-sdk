<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\WinNexo\V20260512\Models\GetSessionScanResultResponseBody;

use AlibabaCloud\Dara\Model;

class items extends Model
{
    /**
     * @var string
     */
    public $graphName;

    /**
     * @var string
     */
    public $handlingStatus;

    /**
     * @var string
     */
    public $resourceName;

    /**
     * @var string
     */
    public $riskLevel;

    /**
     * @var string
     */
    public $suggestionId;

    /**
     * @var string
     */
    public $suggestionSummary;
    protected $_name = [
        'graphName' => 'graphName',
        'handlingStatus' => 'handlingStatus',
        'resourceName' => 'resourceName',
        'riskLevel' => 'riskLevel',
        'suggestionId' => 'suggestionId',
        'suggestionSummary' => 'suggestionSummary',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->graphName) {
            $res['graphName'] = $this->graphName;
        }

        if (null !== $this->handlingStatus) {
            $res['handlingStatus'] = $this->handlingStatus;
        }

        if (null !== $this->resourceName) {
            $res['resourceName'] = $this->resourceName;
        }

        if (null !== $this->riskLevel) {
            $res['riskLevel'] = $this->riskLevel;
        }

        if (null !== $this->suggestionId) {
            $res['suggestionId'] = $this->suggestionId;
        }

        if (null !== $this->suggestionSummary) {
            $res['suggestionSummary'] = $this->suggestionSummary;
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
        if (isset($map['graphName'])) {
            $model->graphName = $map['graphName'];
        }

        if (isset($map['handlingStatus'])) {
            $model->handlingStatus = $map['handlingStatus'];
        }

        if (isset($map['resourceName'])) {
            $model->resourceName = $map['resourceName'];
        }

        if (isset($map['riskLevel'])) {
            $model->riskLevel = $map['riskLevel'];
        }

        if (isset($map['suggestionId'])) {
            $model->suggestionId = $map['suggestionId'];
        }

        if (isset($map['suggestionSummary'])) {
            $model->suggestionSummary = $map['suggestionSummary'];
        }

        return $model;
    }
}
