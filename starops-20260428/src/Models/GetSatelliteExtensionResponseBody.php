<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\STAROps\V20260428\Models;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\STAROps\V20260428\Models\GetSatelliteExtensionResponseBody\extension;

class GetSatelliteExtensionResponseBody extends Model
{
    /**
     * @var int
     */
    public $appliedConfigRevision;

    /**
     * @var int
     */
    public $configRevision;

    /**
     * @var extension
     */
    public $extension;

    /**
     * @var string
     */
    public $machineId;

    /**
     * @var string
     */
    public $machinePresence;

    /**
     * @var string
     */
    public $reportedAt;

    /**
     * @var string
     */
    public $requestId;

    /**
     * @var string
     */
    public $syncStatus;
    protected $_name = [
        'appliedConfigRevision' => 'appliedConfigRevision',
        'configRevision' => 'configRevision',
        'extension' => 'extension',
        'machineId' => 'machineId',
        'machinePresence' => 'machinePresence',
        'reportedAt' => 'reportedAt',
        'requestId' => 'requestId',
        'syncStatus' => 'syncStatus',
    ];

    public function validate()
    {
        if (null !== $this->extension) {
            $this->extension->validate();
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->appliedConfigRevision) {
            $res['appliedConfigRevision'] = $this->appliedConfigRevision;
        }

        if (null !== $this->configRevision) {
            $res['configRevision'] = $this->configRevision;
        }

        if (null !== $this->extension) {
            $res['extension'] = null !== $this->extension ? $this->extension->toArray($noStream) : $this->extension;
        }

        if (null !== $this->machineId) {
            $res['machineId'] = $this->machineId;
        }

        if (null !== $this->machinePresence) {
            $res['machinePresence'] = $this->machinePresence;
        }

        if (null !== $this->reportedAt) {
            $res['reportedAt'] = $this->reportedAt;
        }

        if (null !== $this->requestId) {
            $res['requestId'] = $this->requestId;
        }

        if (null !== $this->syncStatus) {
            $res['syncStatus'] = $this->syncStatus;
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
        if (isset($map['appliedConfigRevision'])) {
            $model->appliedConfigRevision = $map['appliedConfigRevision'];
        }

        if (isset($map['configRevision'])) {
            $model->configRevision = $map['configRevision'];
        }

        if (isset($map['extension'])) {
            $model->extension = extension::fromMap($map['extension']);
        }

        if (isset($map['machineId'])) {
            $model->machineId = $map['machineId'];
        }

        if (isset($map['machinePresence'])) {
            $model->machinePresence = $map['machinePresence'];
        }

        if (isset($map['reportedAt'])) {
            $model->reportedAt = $map['reportedAt'];
        }

        if (isset($map['requestId'])) {
            $model->requestId = $map['requestId'];
        }

        if (isset($map['syncStatus'])) {
            $model->syncStatus = $map['syncStatus'];
        }

        return $model;
    }
}
