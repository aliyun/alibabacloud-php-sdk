<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Sas\V20181203\Models\ListChokePointNodeResponseBody;

use AlibabaCloud\Dara\Model;

class chokePointNodeList extends Model
{
    /**
     * @var string
     */
    public $nodeDetail;

    /**
     * @var string
     */
    public $nodeName;

    /**
     * @var string
     */
    public $nodeType;

    /**
     * @var string
     */
    public $nodeUuid;

    /**
     * @var int
     */
    public $sensitiveAssetCount;

    /**
     * @var int
     */
    public $throughPathCount;
    protected $_name = [
        'nodeDetail' => 'NodeDetail',
        'nodeName' => 'NodeName',
        'nodeType' => 'NodeType',
        'nodeUuid' => 'NodeUuid',
        'sensitiveAssetCount' => 'SensitiveAssetCount',
        'throughPathCount' => 'ThroughPathCount',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->nodeDetail) {
            $res['NodeDetail'] = $this->nodeDetail;
        }

        if (null !== $this->nodeName) {
            $res['NodeName'] = $this->nodeName;
        }

        if (null !== $this->nodeType) {
            $res['NodeType'] = $this->nodeType;
        }

        if (null !== $this->nodeUuid) {
            $res['NodeUuid'] = $this->nodeUuid;
        }

        if (null !== $this->sensitiveAssetCount) {
            $res['SensitiveAssetCount'] = $this->sensitiveAssetCount;
        }

        if (null !== $this->throughPathCount) {
            $res['ThroughPathCount'] = $this->throughPathCount;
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
        if (isset($map['NodeDetail'])) {
            $model->nodeDetail = $map['NodeDetail'];
        }

        if (isset($map['NodeName'])) {
            $model->nodeName = $map['NodeName'];
        }

        if (isset($map['NodeType'])) {
            $model->nodeType = $map['NodeType'];
        }

        if (isset($map['NodeUuid'])) {
            $model->nodeUuid = $map['NodeUuid'];
        }

        if (isset($map['SensitiveAssetCount'])) {
            $model->sensitiveAssetCount = $map['SensitiveAssetCount'];
        }

        if (isset($map['ThroughPathCount'])) {
            $model->throughPathCount = $map['ThroughPathCount'];
        }

        return $model;
    }
}
