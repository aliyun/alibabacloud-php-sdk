<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Rds\V20140815\Models\DescribeSQLCatalogTemplateResponseBody;

use AlibabaCloud\Dara\Model;

class template extends Model
{
    /**
     * @var int
     */
    public $affectedRows30Days;

    /**
     * @var int
     */
    public $affectedRows7Days;

    /**
     * @var mixed[][]
     */
    public $alertRuleReferences;

    /**
     * @var mixed[]
     */
    public $anomalyEvidence;

    /**
     * @var string[]
     */
    public $anomalyFlags;

    /**
     * @var int
     */
    public $averageLatencyMicroseconds30Days;

    /**
     * @var int
     */
    public $averageLatencyMicroseconds7Days;

    /**
     * @var bool
     */
    public $catalogAvailable;

    /**
     * @var string
     */
    public $coverageMode;

    /**
     * @var string
     */
    public $coverageStart;

    /**
     * @var bool
     */
    public $currentTop;

    /**
     * @var string
     */
    public $databaseName;

    /**
     * @var int
     */
    public $errorCount30Days;

    /**
     * @var int
     */
    public $errorCount7Days;

    /**
     * @var string
     */
    public $errorRate30Days;

    /**
     * @var string
     */
    public $errorRate7Days;

    /**
     * @var int
     */
    public $executionCount30Days;

    /**
     * @var int
     */
    public $executionCount7Days;

    /**
     * @var int
     */
    public $executionCountTotal;

    /**
     * @var string
     */
    public $factsAsOf;

    /**
     * @var string
     */
    public $firstSeenAt;

    /**
     * @var string
     */
    public $lastSeenAt;

    /**
     * @var int
     */
    public $latencySampleCount7Days;

    /**
     * @var mixed[]
     */
    public $manualProfile;

    /**
     * @var int
     */
    public $maximumLatencyMicroseconds30Days;

    /**
     * @var int
     */
    public $maximumLatencyMicroseconds7Days;

    /**
     * @var int
     */
    public $p95LatencyMicroseconds30Days;

    /**
     * @var int
     */
    public $p95LatencyMicroseconds7Days;

    /**
     * @var int
     */
    public $p99LatencyMicroseconds7Days;

    /**
     * @var string
     */
    public $parameterHash;

    /**
     * @var string
     */
    public $parameterVersion;

    /**
     * @var mixed[]
     */
    public $profile;

    /**
     * @var string
     */
    public $profileStatus;

    /**
     * @var string
     */
    public $profileTaskId;

    /**
     * @var int
     */
    public $profileVersion;

    /**
     * @var string
     */
    public $representativeSQL;

    /**
     * @var int
     */
    public $rowsExamined30Days;

    /**
     * @var int
     */
    public $rowsExamined7Days;

    /**
     * @var string
     */
    public $SQLDigest;

    /**
     * @var string
     */
    public $SQLType;

    /**
     * @var string
     */
    public $sourceCompleteThrough;

    /**
     * @var string
     */
    public $sourceSnapshotId;

    /**
     * @var string
     */
    public $tableList;

    /**
     * @var string[]
     */
    public $tableNames;

    /**
     * @var string[]
     */
    public $tags;

    /**
     * @var string
     */
    public $templateId;

    /**
     * @var string
     */
    public $templateSQL;

    /**
     * @var int
     */
    public $templateSQLFullBytes;

    /**
     * @var string
     */
    public $templateSQLSHA256;

    /**
     * @var int
     */
    public $templateSQLStoredBytes;

    /**
     * @var bool
     */
    public $templateSQLTruncated;

    /**
     * @var mixed[][]
     */
    public $throttleRuleReferences;

    /**
     * @var int
     */
    public $updatedGeneration;

    /**
     * @var string
     */
    public $usageWindowEnd;

    /**
     * @var string
     */
    public $usageWindowStart;
    protected $_name = [
        'affectedRows30Days' => 'AffectedRows30Days',
        'affectedRows7Days' => 'AffectedRows7Days',
        'alertRuleReferences' => 'AlertRuleReferences',
        'anomalyEvidence' => 'AnomalyEvidence',
        'anomalyFlags' => 'AnomalyFlags',
        'averageLatencyMicroseconds30Days' => 'AverageLatencyMicroseconds30Days',
        'averageLatencyMicroseconds7Days' => 'AverageLatencyMicroseconds7Days',
        'catalogAvailable' => 'CatalogAvailable',
        'coverageMode' => 'CoverageMode',
        'coverageStart' => 'CoverageStart',
        'currentTop' => 'CurrentTop',
        'databaseName' => 'DatabaseName',
        'errorCount30Days' => 'ErrorCount30Days',
        'errorCount7Days' => 'ErrorCount7Days',
        'errorRate30Days' => 'ErrorRate30Days',
        'errorRate7Days' => 'ErrorRate7Days',
        'executionCount30Days' => 'ExecutionCount30Days',
        'executionCount7Days' => 'ExecutionCount7Days',
        'executionCountTotal' => 'ExecutionCountTotal',
        'factsAsOf' => 'FactsAsOf',
        'firstSeenAt' => 'FirstSeenAt',
        'lastSeenAt' => 'LastSeenAt',
        'latencySampleCount7Days' => 'LatencySampleCount7Days',
        'manualProfile' => 'ManualProfile',
        'maximumLatencyMicroseconds30Days' => 'MaximumLatencyMicroseconds30Days',
        'maximumLatencyMicroseconds7Days' => 'MaximumLatencyMicroseconds7Days',
        'p95LatencyMicroseconds30Days' => 'P95LatencyMicroseconds30Days',
        'p95LatencyMicroseconds7Days' => 'P95LatencyMicroseconds7Days',
        'p99LatencyMicroseconds7Days' => 'P99LatencyMicroseconds7Days',
        'parameterHash' => 'ParameterHash',
        'parameterVersion' => 'ParameterVersion',
        'profile' => 'Profile',
        'profileStatus' => 'ProfileStatus',
        'profileTaskId' => 'ProfileTaskId',
        'profileVersion' => 'ProfileVersion',
        'representativeSQL' => 'RepresentativeSQL',
        'rowsExamined30Days' => 'RowsExamined30Days',
        'rowsExamined7Days' => 'RowsExamined7Days',
        'SQLDigest' => 'SQLDigest',
        'SQLType' => 'SQLType',
        'sourceCompleteThrough' => 'SourceCompleteThrough',
        'sourceSnapshotId' => 'SourceSnapshotId',
        'tableList' => 'TableList',
        'tableNames' => 'TableNames',
        'tags' => 'Tags',
        'templateId' => 'TemplateId',
        'templateSQL' => 'TemplateSQL',
        'templateSQLFullBytes' => 'TemplateSQLFullBytes',
        'templateSQLSHA256' => 'TemplateSQLSHA256',
        'templateSQLStoredBytes' => 'TemplateSQLStoredBytes',
        'templateSQLTruncated' => 'TemplateSQLTruncated',
        'throttleRuleReferences' => 'ThrottleRuleReferences',
        'updatedGeneration' => 'UpdatedGeneration',
        'usageWindowEnd' => 'UsageWindowEnd',
        'usageWindowStart' => 'UsageWindowStart',
    ];

    public function validate()
    {
        if (\is_array($this->alertRuleReferences)) {
            Model::validateArray($this->alertRuleReferences);
        }
        if (\is_array($this->anomalyEvidence)) {
            Model::validateArray($this->anomalyEvidence);
        }
        if (\is_array($this->anomalyFlags)) {
            Model::validateArray($this->anomalyFlags);
        }
        if (\is_array($this->manualProfile)) {
            Model::validateArray($this->manualProfile);
        }
        if (\is_array($this->profile)) {
            Model::validateArray($this->profile);
        }
        if (\is_array($this->tableNames)) {
            Model::validateArray($this->tableNames);
        }
        if (\is_array($this->tags)) {
            Model::validateArray($this->tags);
        }
        if (\is_array($this->throttleRuleReferences)) {
            Model::validateArray($this->throttleRuleReferences);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->affectedRows30Days) {
            $res['AffectedRows30Days'] = $this->affectedRows30Days;
        }

        if (null !== $this->affectedRows7Days) {
            $res['AffectedRows7Days'] = $this->affectedRows7Days;
        }

        if (null !== $this->alertRuleReferences) {
            if (\is_array($this->alertRuleReferences)) {
                $res['AlertRuleReferences'] = [];
                $n1 = 0;
                foreach ($this->alertRuleReferences as $item1) {
                    if (\is_array($item1)) {
                        $res['AlertRuleReferences'][$n1] = [];
                        foreach ($item1 as $key2 => $value2) {
                            $res['AlertRuleReferences'][$n1][$key2] = $value2;
                        }
                    }
                    ++$n1;
                }
            }
        }

        if (null !== $this->anomalyEvidence) {
            if (\is_array($this->anomalyEvidence)) {
                $res['AnomalyEvidence'] = [];
                foreach ($this->anomalyEvidence as $key1 => $value1) {
                    $res['AnomalyEvidence'][$key1] = $value1;
                }
            }
        }

        if (null !== $this->anomalyFlags) {
            if (\is_array($this->anomalyFlags)) {
                $res['AnomalyFlags'] = [];
                $n1 = 0;
                foreach ($this->anomalyFlags as $item1) {
                    $res['AnomalyFlags'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->averageLatencyMicroseconds30Days) {
            $res['AverageLatencyMicroseconds30Days'] = $this->averageLatencyMicroseconds30Days;
        }

        if (null !== $this->averageLatencyMicroseconds7Days) {
            $res['AverageLatencyMicroseconds7Days'] = $this->averageLatencyMicroseconds7Days;
        }

        if (null !== $this->catalogAvailable) {
            $res['CatalogAvailable'] = $this->catalogAvailable;
        }

        if (null !== $this->coverageMode) {
            $res['CoverageMode'] = $this->coverageMode;
        }

        if (null !== $this->coverageStart) {
            $res['CoverageStart'] = $this->coverageStart;
        }

        if (null !== $this->currentTop) {
            $res['CurrentTop'] = $this->currentTop;
        }

        if (null !== $this->databaseName) {
            $res['DatabaseName'] = $this->databaseName;
        }

        if (null !== $this->errorCount30Days) {
            $res['ErrorCount30Days'] = $this->errorCount30Days;
        }

        if (null !== $this->errorCount7Days) {
            $res['ErrorCount7Days'] = $this->errorCount7Days;
        }

        if (null !== $this->errorRate30Days) {
            $res['ErrorRate30Days'] = $this->errorRate30Days;
        }

        if (null !== $this->errorRate7Days) {
            $res['ErrorRate7Days'] = $this->errorRate7Days;
        }

        if (null !== $this->executionCount30Days) {
            $res['ExecutionCount30Days'] = $this->executionCount30Days;
        }

        if (null !== $this->executionCount7Days) {
            $res['ExecutionCount7Days'] = $this->executionCount7Days;
        }

        if (null !== $this->executionCountTotal) {
            $res['ExecutionCountTotal'] = $this->executionCountTotal;
        }

        if (null !== $this->factsAsOf) {
            $res['FactsAsOf'] = $this->factsAsOf;
        }

        if (null !== $this->firstSeenAt) {
            $res['FirstSeenAt'] = $this->firstSeenAt;
        }

        if (null !== $this->lastSeenAt) {
            $res['LastSeenAt'] = $this->lastSeenAt;
        }

        if (null !== $this->latencySampleCount7Days) {
            $res['LatencySampleCount7Days'] = $this->latencySampleCount7Days;
        }

        if (null !== $this->manualProfile) {
            if (\is_array($this->manualProfile)) {
                $res['ManualProfile'] = [];
                foreach ($this->manualProfile as $key1 => $value1) {
                    $res['ManualProfile'][$key1] = $value1;
                }
            }
        }

        if (null !== $this->maximumLatencyMicroseconds30Days) {
            $res['MaximumLatencyMicroseconds30Days'] = $this->maximumLatencyMicroseconds30Days;
        }

        if (null !== $this->maximumLatencyMicroseconds7Days) {
            $res['MaximumLatencyMicroseconds7Days'] = $this->maximumLatencyMicroseconds7Days;
        }

        if (null !== $this->p95LatencyMicroseconds30Days) {
            $res['P95LatencyMicroseconds30Days'] = $this->p95LatencyMicroseconds30Days;
        }

        if (null !== $this->p95LatencyMicroseconds7Days) {
            $res['P95LatencyMicroseconds7Days'] = $this->p95LatencyMicroseconds7Days;
        }

        if (null !== $this->p99LatencyMicroseconds7Days) {
            $res['P99LatencyMicroseconds7Days'] = $this->p99LatencyMicroseconds7Days;
        }

        if (null !== $this->parameterHash) {
            $res['ParameterHash'] = $this->parameterHash;
        }

        if (null !== $this->parameterVersion) {
            $res['ParameterVersion'] = $this->parameterVersion;
        }

        if (null !== $this->profile) {
            if (\is_array($this->profile)) {
                $res['Profile'] = [];
                foreach ($this->profile as $key1 => $value1) {
                    $res['Profile'][$key1] = $value1;
                }
            }
        }

        if (null !== $this->profileStatus) {
            $res['ProfileStatus'] = $this->profileStatus;
        }

        if (null !== $this->profileTaskId) {
            $res['ProfileTaskId'] = $this->profileTaskId;
        }

        if (null !== $this->profileVersion) {
            $res['ProfileVersion'] = $this->profileVersion;
        }

        if (null !== $this->representativeSQL) {
            $res['RepresentativeSQL'] = $this->representativeSQL;
        }

        if (null !== $this->rowsExamined30Days) {
            $res['RowsExamined30Days'] = $this->rowsExamined30Days;
        }

        if (null !== $this->rowsExamined7Days) {
            $res['RowsExamined7Days'] = $this->rowsExamined7Days;
        }

        if (null !== $this->SQLDigest) {
            $res['SQLDigest'] = $this->SQLDigest;
        }

        if (null !== $this->SQLType) {
            $res['SQLType'] = $this->SQLType;
        }

        if (null !== $this->sourceCompleteThrough) {
            $res['SourceCompleteThrough'] = $this->sourceCompleteThrough;
        }

        if (null !== $this->sourceSnapshotId) {
            $res['SourceSnapshotId'] = $this->sourceSnapshotId;
        }

        if (null !== $this->tableList) {
            $res['TableList'] = $this->tableList;
        }

        if (null !== $this->tableNames) {
            if (\is_array($this->tableNames)) {
                $res['TableNames'] = [];
                $n1 = 0;
                foreach ($this->tableNames as $item1) {
                    $res['TableNames'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->tags) {
            if (\is_array($this->tags)) {
                $res['Tags'] = [];
                $n1 = 0;
                foreach ($this->tags as $item1) {
                    $res['Tags'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->templateId) {
            $res['TemplateId'] = $this->templateId;
        }

        if (null !== $this->templateSQL) {
            $res['TemplateSQL'] = $this->templateSQL;
        }

        if (null !== $this->templateSQLFullBytes) {
            $res['TemplateSQLFullBytes'] = $this->templateSQLFullBytes;
        }

        if (null !== $this->templateSQLSHA256) {
            $res['TemplateSQLSHA256'] = $this->templateSQLSHA256;
        }

        if (null !== $this->templateSQLStoredBytes) {
            $res['TemplateSQLStoredBytes'] = $this->templateSQLStoredBytes;
        }

        if (null !== $this->templateSQLTruncated) {
            $res['TemplateSQLTruncated'] = $this->templateSQLTruncated;
        }

        if (null !== $this->throttleRuleReferences) {
            if (\is_array($this->throttleRuleReferences)) {
                $res['ThrottleRuleReferences'] = [];
                $n1 = 0;
                foreach ($this->throttleRuleReferences as $item1) {
                    if (\is_array($item1)) {
                        $res['ThrottleRuleReferences'][$n1] = [];
                        foreach ($item1 as $key2 => $value2) {
                            $res['ThrottleRuleReferences'][$n1][$key2] = $value2;
                        }
                    }
                    ++$n1;
                }
            }
        }

        if (null !== $this->updatedGeneration) {
            $res['UpdatedGeneration'] = $this->updatedGeneration;
        }

        if (null !== $this->usageWindowEnd) {
            $res['UsageWindowEnd'] = $this->usageWindowEnd;
        }

        if (null !== $this->usageWindowStart) {
            $res['UsageWindowStart'] = $this->usageWindowStart;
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
        if (isset($map['AffectedRows30Days'])) {
            $model->affectedRows30Days = $map['AffectedRows30Days'];
        }

        if (isset($map['AffectedRows7Days'])) {
            $model->affectedRows7Days = $map['AffectedRows7Days'];
        }

        if (isset($map['AlertRuleReferences'])) {
            if (!empty($map['AlertRuleReferences'])) {
                $model->alertRuleReferences = [];
                $n1 = 0;
                foreach ($map['AlertRuleReferences'] as $item1) {
                    if (!empty($item1)) {
                        $model->alertRuleReferences[$n1] = [];
                        foreach ($item1 as $key2 => $value2) {
                            $model->alertRuleReferences[$n1][$key2] = $value2;
                        }
                    }
                    ++$n1;
                }
            }
        }

        if (isset($map['AnomalyEvidence'])) {
            if (!empty($map['AnomalyEvidence'])) {
                $model->anomalyEvidence = [];
                foreach ($map['AnomalyEvidence'] as $key1 => $value1) {
                    $model->anomalyEvidence[$key1] = $value1;
                }
            }
        }

        if (isset($map['AnomalyFlags'])) {
            if (!empty($map['AnomalyFlags'])) {
                $model->anomalyFlags = [];
                $n1 = 0;
                foreach ($map['AnomalyFlags'] as $item1) {
                    $model->anomalyFlags[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['AverageLatencyMicroseconds30Days'])) {
            $model->averageLatencyMicroseconds30Days = $map['AverageLatencyMicroseconds30Days'];
        }

        if (isset($map['AverageLatencyMicroseconds7Days'])) {
            $model->averageLatencyMicroseconds7Days = $map['AverageLatencyMicroseconds7Days'];
        }

        if (isset($map['CatalogAvailable'])) {
            $model->catalogAvailable = $map['CatalogAvailable'];
        }

        if (isset($map['CoverageMode'])) {
            $model->coverageMode = $map['CoverageMode'];
        }

        if (isset($map['CoverageStart'])) {
            $model->coverageStart = $map['CoverageStart'];
        }

        if (isset($map['CurrentTop'])) {
            $model->currentTop = $map['CurrentTop'];
        }

        if (isset($map['DatabaseName'])) {
            $model->databaseName = $map['DatabaseName'];
        }

        if (isset($map['ErrorCount30Days'])) {
            $model->errorCount30Days = $map['ErrorCount30Days'];
        }

        if (isset($map['ErrorCount7Days'])) {
            $model->errorCount7Days = $map['ErrorCount7Days'];
        }

        if (isset($map['ErrorRate30Days'])) {
            $model->errorRate30Days = $map['ErrorRate30Days'];
        }

        if (isset($map['ErrorRate7Days'])) {
            $model->errorRate7Days = $map['ErrorRate7Days'];
        }

        if (isset($map['ExecutionCount30Days'])) {
            $model->executionCount30Days = $map['ExecutionCount30Days'];
        }

        if (isset($map['ExecutionCount7Days'])) {
            $model->executionCount7Days = $map['ExecutionCount7Days'];
        }

        if (isset($map['ExecutionCountTotal'])) {
            $model->executionCountTotal = $map['ExecutionCountTotal'];
        }

        if (isset($map['FactsAsOf'])) {
            $model->factsAsOf = $map['FactsAsOf'];
        }

        if (isset($map['FirstSeenAt'])) {
            $model->firstSeenAt = $map['FirstSeenAt'];
        }

        if (isset($map['LastSeenAt'])) {
            $model->lastSeenAt = $map['LastSeenAt'];
        }

        if (isset($map['LatencySampleCount7Days'])) {
            $model->latencySampleCount7Days = $map['LatencySampleCount7Days'];
        }

        if (isset($map['ManualProfile'])) {
            if (!empty($map['ManualProfile'])) {
                $model->manualProfile = [];
                foreach ($map['ManualProfile'] as $key1 => $value1) {
                    $model->manualProfile[$key1] = $value1;
                }
            }
        }

        if (isset($map['MaximumLatencyMicroseconds30Days'])) {
            $model->maximumLatencyMicroseconds30Days = $map['MaximumLatencyMicroseconds30Days'];
        }

        if (isset($map['MaximumLatencyMicroseconds7Days'])) {
            $model->maximumLatencyMicroseconds7Days = $map['MaximumLatencyMicroseconds7Days'];
        }

        if (isset($map['P95LatencyMicroseconds30Days'])) {
            $model->p95LatencyMicroseconds30Days = $map['P95LatencyMicroseconds30Days'];
        }

        if (isset($map['P95LatencyMicroseconds7Days'])) {
            $model->p95LatencyMicroseconds7Days = $map['P95LatencyMicroseconds7Days'];
        }

        if (isset($map['P99LatencyMicroseconds7Days'])) {
            $model->p99LatencyMicroseconds7Days = $map['P99LatencyMicroseconds7Days'];
        }

        if (isset($map['ParameterHash'])) {
            $model->parameterHash = $map['ParameterHash'];
        }

        if (isset($map['ParameterVersion'])) {
            $model->parameterVersion = $map['ParameterVersion'];
        }

        if (isset($map['Profile'])) {
            if (!empty($map['Profile'])) {
                $model->profile = [];
                foreach ($map['Profile'] as $key1 => $value1) {
                    $model->profile[$key1] = $value1;
                }
            }
        }

        if (isset($map['ProfileStatus'])) {
            $model->profileStatus = $map['ProfileStatus'];
        }

        if (isset($map['ProfileTaskId'])) {
            $model->profileTaskId = $map['ProfileTaskId'];
        }

        if (isset($map['ProfileVersion'])) {
            $model->profileVersion = $map['ProfileVersion'];
        }

        if (isset($map['RepresentativeSQL'])) {
            $model->representativeSQL = $map['RepresentativeSQL'];
        }

        if (isset($map['RowsExamined30Days'])) {
            $model->rowsExamined30Days = $map['RowsExamined30Days'];
        }

        if (isset($map['RowsExamined7Days'])) {
            $model->rowsExamined7Days = $map['RowsExamined7Days'];
        }

        if (isset($map['SQLDigest'])) {
            $model->SQLDigest = $map['SQLDigest'];
        }

        if (isset($map['SQLType'])) {
            $model->SQLType = $map['SQLType'];
        }

        if (isset($map['SourceCompleteThrough'])) {
            $model->sourceCompleteThrough = $map['SourceCompleteThrough'];
        }

        if (isset($map['SourceSnapshotId'])) {
            $model->sourceSnapshotId = $map['SourceSnapshotId'];
        }

        if (isset($map['TableList'])) {
            $model->tableList = $map['TableList'];
        }

        if (isset($map['TableNames'])) {
            if (!empty($map['TableNames'])) {
                $model->tableNames = [];
                $n1 = 0;
                foreach ($map['TableNames'] as $item1) {
                    $model->tableNames[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['Tags'])) {
            if (!empty($map['Tags'])) {
                $model->tags = [];
                $n1 = 0;
                foreach ($map['Tags'] as $item1) {
                    $model->tags[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['TemplateId'])) {
            $model->templateId = $map['TemplateId'];
        }

        if (isset($map['TemplateSQL'])) {
            $model->templateSQL = $map['TemplateSQL'];
        }

        if (isset($map['TemplateSQLFullBytes'])) {
            $model->templateSQLFullBytes = $map['TemplateSQLFullBytes'];
        }

        if (isset($map['TemplateSQLSHA256'])) {
            $model->templateSQLSHA256 = $map['TemplateSQLSHA256'];
        }

        if (isset($map['TemplateSQLStoredBytes'])) {
            $model->templateSQLStoredBytes = $map['TemplateSQLStoredBytes'];
        }

        if (isset($map['TemplateSQLTruncated'])) {
            $model->templateSQLTruncated = $map['TemplateSQLTruncated'];
        }

        if (isset($map['ThrottleRuleReferences'])) {
            if (!empty($map['ThrottleRuleReferences'])) {
                $model->throttleRuleReferences = [];
                $n1 = 0;
                foreach ($map['ThrottleRuleReferences'] as $item1) {
                    if (!empty($item1)) {
                        $model->throttleRuleReferences[$n1] = [];
                        foreach ($item1 as $key2 => $value2) {
                            $model->throttleRuleReferences[$n1][$key2] = $value2;
                        }
                    }
                    ++$n1;
                }
            }
        }

        if (isset($map['UpdatedGeneration'])) {
            $model->updatedGeneration = $map['UpdatedGeneration'];
        }

        if (isset($map['UsageWindowEnd'])) {
            $model->usageWindowEnd = $map['UsageWindowEnd'];
        }

        if (isset($map['UsageWindowStart'])) {
            $model->usageWindowStart = $map['UsageWindowStart'];
        }

        return $model;
    }
}
