<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Aiad\V20261022\Models\ListAiGenerationWithSuperResolutionJobResponseBody\jobs;

use AlibabaCloud\Dara\Model;

class inputAssets extends Model
{
    /**
     * @var int
     */
    public $index;

    /**
     * @var string
     */
    public $mediaId;

    /**
     * @var string
     */
    public $slot;

    /**
     * @var string
     */
    public $uploadRecordId;
    protected $_name = [
        'index' => 'Index',
        'mediaId' => 'MediaId',
        'slot' => 'Slot',
        'uploadRecordId' => 'UploadRecordId',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->index) {
            $res['Index'] = $this->index;
        }

        if (null !== $this->mediaId) {
            $res['MediaId'] = $this->mediaId;
        }

        if (null !== $this->slot) {
            $res['Slot'] = $this->slot;
        }

        if (null !== $this->uploadRecordId) {
            $res['UploadRecordId'] = $this->uploadRecordId;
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
        if (isset($map['Index'])) {
            $model->index = $map['Index'];
        }

        if (isset($map['MediaId'])) {
            $model->mediaId = $map['MediaId'];
        }

        if (isset($map['Slot'])) {
            $model->slot = $map['Slot'];
        }

        if (isset($map['UploadRecordId'])) {
            $model->uploadRecordId = $map['UploadRecordId'];
        }

        return $model;
    }
}
