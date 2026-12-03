<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Yike\V20260707\Models\GetVideoRemakeRenderJobResponseBody\job\jobResult;

use AlibabaCloud\Dara\Model;

class output extends Model
{
    /**
     * @var string
     */
    public $editingProjectId;

    /**
     * @var string
     */
    public $language;

    /**
     * @var string
     */
    public $mediaUrl;
    protected $_name = [
        'editingProjectId' => 'EditingProjectId',
        'language' => 'Language',
        'mediaUrl' => 'MediaUrl',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->editingProjectId) {
            $res['EditingProjectId'] = $this->editingProjectId;
        }

        if (null !== $this->language) {
            $res['Language'] = $this->language;
        }

        if (null !== $this->mediaUrl) {
            $res['MediaUrl'] = $this->mediaUrl;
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
        if (isset($map['EditingProjectId'])) {
            $model->editingProjectId = $map['EditingProjectId'];
        }

        if (isset($map['Language'])) {
            $model->language = $map['Language'];
        }

        if (isset($map['MediaUrl'])) {
            $model->mediaUrl = $map['MediaUrl'];
        }

        return $model;
    }
}
