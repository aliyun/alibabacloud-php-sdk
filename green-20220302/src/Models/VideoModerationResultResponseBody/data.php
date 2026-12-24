<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Green\V20220302\Models\VideoModerationResultResponseBody;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\Green\V20220302\Models\VideoModerationResultResponseBody\data\audioResult;
use AlibabaCloud\SDK\Green\V20220302\Models\VideoModerationResultResponseBody\data\coverResult;
use AlibabaCloud\SDK\Green\V20220302\Models\VideoModerationResultResponseBody\data\ext;
use AlibabaCloud\SDK\Green\V20220302\Models\VideoModerationResultResponseBody\data\frameResult;
use AlibabaCloud\SDK\Green\V20220302\Models\VideoModerationResultResponseBody\data\titleResult;

class data extends Model
{
    /**
     * @var audioResult
     */
    public $audioResult;

    /**
     * @var coverResult
     */
    public $coverResult;

    /**
     * @var string
     */
    public $dataId;

    /**
     * @var ext
     */
    public $ext;

    /**
     * @var frameResult
     */
    public $frameResult;

    /**
     * @var string
     */
    public $liveId;

    /**
     * @var string
     */
    public $manualTaskId;

    /**
     * @var string
     */
    public $riskLevel;

    /**
     * @var string
     */
    public $taskId;

    /**
     * @var titleResult
     */
    public $titleResult;
    protected $_name = [
        'audioResult' => 'AudioResult',
        'coverResult' => 'CoverResult',
        'dataId' => 'DataId',
        'ext' => 'Ext',
        'frameResult' => 'FrameResult',
        'liveId' => 'LiveId',
        'manualTaskId' => 'ManualTaskId',
        'riskLevel' => 'RiskLevel',
        'taskId' => 'TaskId',
        'titleResult' => 'TitleResult',
    ];

    public function validate()
    {
        if (null !== $this->audioResult) {
            $this->audioResult->validate();
        }
        if (null !== $this->coverResult) {
            $this->coverResult->validate();
        }
        if (null !== $this->ext) {
            $this->ext->validate();
        }
        if (null !== $this->frameResult) {
            $this->frameResult->validate();
        }
        if (null !== $this->titleResult) {
            $this->titleResult->validate();
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->audioResult) {
            $res['AudioResult'] = null !== $this->audioResult ? $this->audioResult->toArray($noStream) : $this->audioResult;
        }

        if (null !== $this->coverResult) {
            $res['CoverResult'] = null !== $this->coverResult ? $this->coverResult->toArray($noStream) : $this->coverResult;
        }

        if (null !== $this->dataId) {
            $res['DataId'] = $this->dataId;
        }

        if (null !== $this->ext) {
            $res['Ext'] = null !== $this->ext ? $this->ext->toArray($noStream) : $this->ext;
        }

        if (null !== $this->frameResult) {
            $res['FrameResult'] = null !== $this->frameResult ? $this->frameResult->toArray($noStream) : $this->frameResult;
        }

        if (null !== $this->liveId) {
            $res['LiveId'] = $this->liveId;
        }

        if (null !== $this->manualTaskId) {
            $res['ManualTaskId'] = $this->manualTaskId;
        }

        if (null !== $this->riskLevel) {
            $res['RiskLevel'] = $this->riskLevel;
        }

        if (null !== $this->taskId) {
            $res['TaskId'] = $this->taskId;
        }

        if (null !== $this->titleResult) {
            $res['TitleResult'] = null !== $this->titleResult ? $this->titleResult->toArray($noStream) : $this->titleResult;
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
        if (isset($map['AudioResult'])) {
            $model->audioResult = audioResult::fromMap($map['AudioResult']);
        }

        if (isset($map['CoverResult'])) {
            $model->coverResult = coverResult::fromMap($map['CoverResult']);
        }

        if (isset($map['DataId'])) {
            $model->dataId = $map['DataId'];
        }

        if (isset($map['Ext'])) {
            $model->ext = ext::fromMap($map['Ext']);
        }

        if (isset($map['FrameResult'])) {
            $model->frameResult = frameResult::fromMap($map['FrameResult']);
        }

        if (isset($map['LiveId'])) {
            $model->liveId = $map['LiveId'];
        }

        if (isset($map['ManualTaskId'])) {
            $model->manualTaskId = $map['ManualTaskId'];
        }

        if (isset($map['RiskLevel'])) {
            $model->riskLevel = $map['RiskLevel'];
        }

        if (isset($map['TaskId'])) {
            $model->taskId = $map['TaskId'];
        }

        if (isset($map['TitleResult'])) {
            $model->titleResult = titleResult::fromMap($map['TitleResult']);
        }

        return $model;
    }
}
