<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\DlfNext\V20250310\Models;

use AlibabaCloud\Dara\Model;

class CleanRoomRunAsset extends Model
{
    /**
     * @var int
     */
    public $assetVersion;

    /**
     * @var string
     */
    public $ref;

    /**
     * @var int
     */
    public $snapshotId;
    protected $_name = [
        'assetVersion' => 'assetVersion',
        'ref' => 'ref',
        'snapshotId' => 'snapshotId',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->assetVersion) {
            $res['assetVersion'] = $this->assetVersion;
        }

        if (null !== $this->ref) {
            $res['ref'] = $this->ref;
        }

        if (null !== $this->snapshotId) {
            $res['snapshotId'] = $this->snapshotId;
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
        if (isset($map['assetVersion'])) {
            $model->assetVersion = $map['assetVersion'];
        }

        if (isset($map['ref'])) {
            $model->ref = $map['ref'];
        }

        if (isset($map['snapshotId'])) {
            $model->snapshotId = $map['snapshotId'];
        }

        return $model;
    }
}
