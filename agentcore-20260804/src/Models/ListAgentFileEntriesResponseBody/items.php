<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\AgentCore\V20260804\Models\ListAgentFileEntriesResponseBody;

use AlibabaCloud\Dara\Model;

class items extends Model
{
    /**
     * @var string
     */
    public $kind;

    /**
     * @var string
     */
    public $lastModified;

    /**
     * @var string
     */
    public $name;

    /**
     * @var string
     */
    public $path;

    /**
     * @var bool
     */
    public $previewable;

    /**
     * @var int
     */
    public $sizeBytes;
    protected $_name = [
        'kind' => 'kind',
        'lastModified' => 'lastModified',
        'name' => 'name',
        'path' => 'path',
        'previewable' => 'previewable',
        'sizeBytes' => 'sizeBytes',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->kind) {
            $res['kind'] = $this->kind;
        }

        if (null !== $this->lastModified) {
            $res['lastModified'] = $this->lastModified;
        }

        if (null !== $this->name) {
            $res['name'] = $this->name;
        }

        if (null !== $this->path) {
            $res['path'] = $this->path;
        }

        if (null !== $this->previewable) {
            $res['previewable'] = $this->previewable;
        }

        if (null !== $this->sizeBytes) {
            $res['sizeBytes'] = $this->sizeBytes;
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
        if (isset($map['kind'])) {
            $model->kind = $map['kind'];
        }

        if (isset($map['lastModified'])) {
            $model->lastModified = $map['lastModified'];
        }

        if (isset($map['name'])) {
            $model->name = $map['name'];
        }

        if (isset($map['path'])) {
            $model->path = $map['path'];
        }

        if (isset($map['previewable'])) {
            $model->previewable = $map['previewable'];
        }

        if (isset($map['sizeBytes'])) {
            $model->sizeBytes = $map['sizeBytes'];
        }

        return $model;
    }
}
