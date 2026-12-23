<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\WinNexo\V20260512\Models\GetWorkItemRunSummariesResponseBody\items;

use AlibabaCloud\Dara\Model;

class runSummaryFile extends Model
{
    /**
     * @var string
     */
    public $artifactId;

    /**
     * @var string
     */
    public $contentType;

    /**
     * @var bool
     */
    public $downloadable;

    /**
     * @var string
     */
    public $fileName;

    /**
     * @var bool
     */
    public $previewable;

    /**
     * @var string
     */
    public $refUrl;
    protected $_name = [
        'artifactId' => 'artifactId',
        'contentType' => 'contentType',
        'downloadable' => 'downloadable',
        'fileName' => 'fileName',
        'previewable' => 'previewable',
        'refUrl' => 'refUrl',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->artifactId) {
            $res['artifactId'] = $this->artifactId;
        }

        if (null !== $this->contentType) {
            $res['contentType'] = $this->contentType;
        }

        if (null !== $this->downloadable) {
            $res['downloadable'] = $this->downloadable;
        }

        if (null !== $this->fileName) {
            $res['fileName'] = $this->fileName;
        }

        if (null !== $this->previewable) {
            $res['previewable'] = $this->previewable;
        }

        if (null !== $this->refUrl) {
            $res['refUrl'] = $this->refUrl;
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
        if (isset($map['artifactId'])) {
            $model->artifactId = $map['artifactId'];
        }

        if (isset($map['contentType'])) {
            $model->contentType = $map['contentType'];
        }

        if (isset($map['downloadable'])) {
            $model->downloadable = $map['downloadable'];
        }

        if (isset($map['fileName'])) {
            $model->fileName = $map['fileName'];
        }

        if (isset($map['previewable'])) {
            $model->previewable = $map['previewable'];
        }

        if (isset($map['refUrl'])) {
            $model->refUrl = $map['refUrl'];
        }

        return $model;
    }
}
