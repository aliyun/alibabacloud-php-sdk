<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\RealTranslationAgent\V20260622\Models\GetTranslatedFileUrlResponseBody;

use AlibabaCloud\Dara\Model;

class data extends Model
{
    /**
     * @var string
     */
    public $downloadUrl;

    /**
     * @var int
     */
    public $expireTime;

    /**
     * @var string
     */
    public $fileName;

    /**
     * @var string
     */
    public $subtitleAssFileName;

    /**
     * @var string
     */
    public $subtitleAssUrl;

    /**
     * @var string
     */
    public $subtitleSrtFileName;

    /**
     * @var string
     */
    public $subtitleSrtUrl;

    /**
     * @var bool
     */
    public $topUpRequired;
    protected $_name = [
        'downloadUrl' => 'DownloadUrl',
        'expireTime' => 'ExpireTime',
        'fileName' => 'FileName',
        'subtitleAssFileName' => 'SubtitleAssFileName',
        'subtitleAssUrl' => 'SubtitleAssUrl',
        'subtitleSrtFileName' => 'SubtitleSrtFileName',
        'subtitleSrtUrl' => 'SubtitleSrtUrl',
        'topUpRequired' => 'TopUpRequired',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->downloadUrl) {
            $res['DownloadUrl'] = $this->downloadUrl;
        }

        if (null !== $this->expireTime) {
            $res['ExpireTime'] = $this->expireTime;
        }

        if (null !== $this->fileName) {
            $res['FileName'] = $this->fileName;
        }

        if (null !== $this->subtitleAssFileName) {
            $res['SubtitleAssFileName'] = $this->subtitleAssFileName;
        }

        if (null !== $this->subtitleAssUrl) {
            $res['SubtitleAssUrl'] = $this->subtitleAssUrl;
        }

        if (null !== $this->subtitleSrtFileName) {
            $res['SubtitleSrtFileName'] = $this->subtitleSrtFileName;
        }

        if (null !== $this->subtitleSrtUrl) {
            $res['SubtitleSrtUrl'] = $this->subtitleSrtUrl;
        }

        if (null !== $this->topUpRequired) {
            $res['TopUpRequired'] = $this->topUpRequired;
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
        if (isset($map['DownloadUrl'])) {
            $model->downloadUrl = $map['DownloadUrl'];
        }

        if (isset($map['ExpireTime'])) {
            $model->expireTime = $map['ExpireTime'];
        }

        if (isset($map['FileName'])) {
            $model->fileName = $map['FileName'];
        }

        if (isset($map['SubtitleAssFileName'])) {
            $model->subtitleAssFileName = $map['SubtitleAssFileName'];
        }

        if (isset($map['SubtitleAssUrl'])) {
            $model->subtitleAssUrl = $map['SubtitleAssUrl'];
        }

        if (isset($map['SubtitleSrtFileName'])) {
            $model->subtitleSrtFileName = $map['SubtitleSrtFileName'];
        }

        if (isset($map['SubtitleSrtUrl'])) {
            $model->subtitleSrtUrl = $map['SubtitleSrtUrl'];
        }

        if (isset($map['TopUpRequired'])) {
            $model->topUpRequired = $map['TopUpRequired'];
        }

        return $model;
    }
}
