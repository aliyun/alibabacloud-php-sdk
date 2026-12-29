<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\RealTranslationAgent\V20260622\Models\GetTranslationTaskResponseBody\data\config;

use AlibabaCloud\Dara\Model;

class videoOutput extends Model
{
    /**
     * @var int
     */
    public $customSubtitleCueCount;

    /**
     * @var bool
     */
    public $customSubtitleEnabled;

    /**
     * @var bool
     */
    public $dubbingEnabled;

    /**
     * @var bool
     */
    public $lipSyncEnabled;

    /**
     * @var bool
     */
    public $sourceSubtitleErased;

    /**
     * @var string
     */
    public $subtitleContent;

    /**
     * @var bool
     */
    public $subtitleEnabled;

    /**
     * @var bool
     */
    public $subtitleFileEnabled;

    /**
     * @var string
     */
    public $subtitlePosition;
    protected $_name = [
        'customSubtitleCueCount' => 'CustomSubtitleCueCount',
        'customSubtitleEnabled' => 'CustomSubtitleEnabled',
        'dubbingEnabled' => 'DubbingEnabled',
        'lipSyncEnabled' => 'LipSyncEnabled',
        'sourceSubtitleErased' => 'SourceSubtitleErased',
        'subtitleContent' => 'SubtitleContent',
        'subtitleEnabled' => 'SubtitleEnabled',
        'subtitleFileEnabled' => 'SubtitleFileEnabled',
        'subtitlePosition' => 'SubtitlePosition',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->customSubtitleCueCount) {
            $res['CustomSubtitleCueCount'] = $this->customSubtitleCueCount;
        }

        if (null !== $this->customSubtitleEnabled) {
            $res['CustomSubtitleEnabled'] = $this->customSubtitleEnabled;
        }

        if (null !== $this->dubbingEnabled) {
            $res['DubbingEnabled'] = $this->dubbingEnabled;
        }

        if (null !== $this->lipSyncEnabled) {
            $res['LipSyncEnabled'] = $this->lipSyncEnabled;
        }

        if (null !== $this->sourceSubtitleErased) {
            $res['SourceSubtitleErased'] = $this->sourceSubtitleErased;
        }

        if (null !== $this->subtitleContent) {
            $res['SubtitleContent'] = $this->subtitleContent;
        }

        if (null !== $this->subtitleEnabled) {
            $res['SubtitleEnabled'] = $this->subtitleEnabled;
        }

        if (null !== $this->subtitleFileEnabled) {
            $res['SubtitleFileEnabled'] = $this->subtitleFileEnabled;
        }

        if (null !== $this->subtitlePosition) {
            $res['SubtitlePosition'] = $this->subtitlePosition;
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
        if (isset($map['CustomSubtitleCueCount'])) {
            $model->customSubtitleCueCount = $map['CustomSubtitleCueCount'];
        }

        if (isset($map['CustomSubtitleEnabled'])) {
            $model->customSubtitleEnabled = $map['CustomSubtitleEnabled'];
        }

        if (isset($map['DubbingEnabled'])) {
            $model->dubbingEnabled = $map['DubbingEnabled'];
        }

        if (isset($map['LipSyncEnabled'])) {
            $model->lipSyncEnabled = $map['LipSyncEnabled'];
        }

        if (isset($map['SourceSubtitleErased'])) {
            $model->sourceSubtitleErased = $map['SourceSubtitleErased'];
        }

        if (isset($map['SubtitleContent'])) {
            $model->subtitleContent = $map['SubtitleContent'];
        }

        if (isset($map['SubtitleEnabled'])) {
            $model->subtitleEnabled = $map['SubtitleEnabled'];
        }

        if (isset($map['SubtitleFileEnabled'])) {
            $model->subtitleFileEnabled = $map['SubtitleFileEnabled'];
        }

        if (isset($map['SubtitlePosition'])) {
            $model->subtitlePosition = $map['SubtitlePosition'];
        }

        return $model;
    }
}
