<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Sas\V20181203\Models\GetObjectScanEventResponseBody\data;

use AlibabaCloud\Dara\Model;

class deepAnalyzeInfo extends Model
{
    /**
     * @var int
     */
    public $analyzedAt;

    /**
     * @var string
     */
    public $conclusion;

    /**
     * @var int
     */
    public $durationMs;

    /**
     * @var string
     */
    public $reportUrl;

    /**
     * @var string
     */
    public $status;

    /**
     * @var string
     */
    public $suggestion;
    protected $_name = [
        'analyzedAt' => 'AnalyzedAt',
        'conclusion' => 'Conclusion',
        'durationMs' => 'DurationMs',
        'reportUrl' => 'ReportUrl',
        'status' => 'Status',
        'suggestion' => 'Suggestion',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->analyzedAt) {
            $res['AnalyzedAt'] = $this->analyzedAt;
        }

        if (null !== $this->conclusion) {
            $res['Conclusion'] = $this->conclusion;
        }

        if (null !== $this->durationMs) {
            $res['DurationMs'] = $this->durationMs;
        }

        if (null !== $this->reportUrl) {
            $res['ReportUrl'] = $this->reportUrl;
        }

        if (null !== $this->status) {
            $res['Status'] = $this->status;
        }

        if (null !== $this->suggestion) {
            $res['Suggestion'] = $this->suggestion;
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
        if (isset($map['AnalyzedAt'])) {
            $model->analyzedAt = $map['AnalyzedAt'];
        }

        if (isset($map['Conclusion'])) {
            $model->conclusion = $map['Conclusion'];
        }

        if (isset($map['DurationMs'])) {
            $model->durationMs = $map['DurationMs'];
        }

        if (isset($map['ReportUrl'])) {
            $model->reportUrl = $map['ReportUrl'];
        }

        if (isset($map['Status'])) {
            $model->status = $map['Status'];
        }

        if (isset($map['Suggestion'])) {
            $model->suggestion = $map['Suggestion'];
        }

        return $model;
    }
}
