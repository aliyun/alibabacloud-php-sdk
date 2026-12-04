<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\MaxCompute\V20220104\Models\ListTablePartitionsResponseBody\data;

use AlibabaCloud\Dara\Model;

class partitions extends Model
{
    /**
     * @var int
     */
    public $creationTime;

    /**
     * @var int
     */
    public $lastAccessTime;

    /**
     * @var int
     */
    public $lastDDLTime;

    /**
     * @var int
     */
    public $lastModifiedTime;

    /**
     * @var string
     */
    public $partitionSpec;

    /**
     * @var int
     */
    public $physicalSize;

    /**
     * @var int
     */
    public $size;
    protected $_name = [
        'creationTime' => 'creationTime',
        'lastAccessTime' => 'lastAccessTime',
        'lastDDLTime' => 'lastDDLTime',
        'lastModifiedTime' => 'lastModifiedTime',
        'partitionSpec' => 'partitionSpec',
        'physicalSize' => 'physicalSize',
        'size' => 'size',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->creationTime) {
            $res['creationTime'] = $this->creationTime;
        }

        if (null !== $this->lastAccessTime) {
            $res['lastAccessTime'] = $this->lastAccessTime;
        }

        if (null !== $this->lastDDLTime) {
            $res['lastDDLTime'] = $this->lastDDLTime;
        }

        if (null !== $this->lastModifiedTime) {
            $res['lastModifiedTime'] = $this->lastModifiedTime;
        }

        if (null !== $this->partitionSpec) {
            $res['partitionSpec'] = $this->partitionSpec;
        }

        if (null !== $this->physicalSize) {
            $res['physicalSize'] = $this->physicalSize;
        }

        if (null !== $this->size) {
            $res['size'] = $this->size;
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
        if (isset($map['creationTime'])) {
            $model->creationTime = $map['creationTime'];
        }

        if (isset($map['lastAccessTime'])) {
            $model->lastAccessTime = $map['lastAccessTime'];
        }

        if (isset($map['lastDDLTime'])) {
            $model->lastDDLTime = $map['lastDDLTime'];
        }

        if (isset($map['lastModifiedTime'])) {
            $model->lastModifiedTime = $map['lastModifiedTime'];
        }

        if (isset($map['partitionSpec'])) {
            $model->partitionSpec = $map['partitionSpec'];
        }

        if (isset($map['physicalSize'])) {
            $model->physicalSize = $map['physicalSize'];
        }

        if (isset($map['size'])) {
            $model->size = $map['size'];
        }

        return $model;
    }
}
