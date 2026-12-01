<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Ecd\V20200930\Models;

use AlibabaCloud\Dara\Model;

class DeleteRecordFileRequest extends Model
{
    /**
     * @var string[]
     */
    public $fileNames;

    /**
     * @var string
     */
    public $regionId;
    protected $_name = [
        'fileNames' => 'FileNames',
        'regionId' => 'RegionId',
    ];

    public function validate()
    {
        if (\is_array($this->fileNames)) {
            Model::validateArray($this->fileNames);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->fileNames) {
            if (\is_array($this->fileNames)) {
                $res['FileNames'] = [];
                $n1 = 0;
                foreach ($this->fileNames as $item1) {
                    $res['FileNames'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->regionId) {
            $res['RegionId'] = $this->regionId;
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
        if (isset($map['FileNames'])) {
            if (!empty($map['FileNames'])) {
                $model->fileNames = [];
                $n1 = 0;
                foreach ($map['FileNames'] as $item1) {
                    $model->fileNames[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['RegionId'])) {
            $model->regionId = $map['RegionId'];
        }

        return $model;
    }
}
