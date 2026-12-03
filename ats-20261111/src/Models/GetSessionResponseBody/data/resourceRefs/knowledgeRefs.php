<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\ATS\V20261111\Models\GetSessionResponseBody\data\resourceRefs;

use AlibabaCloud\Dara\Model;

class knowledgeRefs extends Model
{
    /**
     * @var string
     */
    public $directoryPath;

    /**
     * @var string
     */
    public $fileId;

    /**
     * @var string
     */
    public $knowledgeBaseId;
    protected $_name = [
        'directoryPath' => 'DirectoryPath',
        'fileId' => 'FileId',
        'knowledgeBaseId' => 'KnowledgeBaseId',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->directoryPath) {
            $res['DirectoryPath'] = $this->directoryPath;
        }

        if (null !== $this->fileId) {
            $res['FileId'] = $this->fileId;
        }

        if (null !== $this->knowledgeBaseId) {
            $res['KnowledgeBaseId'] = $this->knowledgeBaseId;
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
        if (isset($map['DirectoryPath'])) {
            $model->directoryPath = $map['DirectoryPath'];
        }

        if (isset($map['FileId'])) {
            $model->fileId = $map['FileId'];
        }

        if (isset($map['KnowledgeBaseId'])) {
            $model->knowledgeBaseId = $map['KnowledgeBaseId'];
        }

        return $model;
    }
}
