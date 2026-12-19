<?php
/**
 * This file is part of the GDAL package.
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 *
 * PHP version 7
 *
 * @license GPL License
 */

declare(strict_types=1);

namespace Geo6\GDAL;

use Symfony\Component\Process\Exception\ProcessFailedException;
use Symfony\Component\Process\Process;

/**
 * Implements `ogr2ogr` function.
 *
 * @author Jonathan Beliën <jbe@geo6.be>
 *
 * @link   http://www.gdal.org/ogr2ogr.html
 */
class ogr2ogr
{
    /**
     * @var string
     */
    private $_command;

    /**
     * @var string{}
     */
    private $_options;

    /**
     * @var string
     */
    private $_destination;

    /**
     * @var string
     */
    private $_source;

    /**
     * @var string[]
     */
    private $_layers;

    /**
     * @param string   $destination Destination datasource.
     * @param string   $source      Source datasource.
     * @param string[] $layers      Layers from source datasource (optional).
     *
     * @return void
     */
    public function __construct(string $destination, string $source, $layers = [])
    {
        $this->_destination = $destination;
        $this->_source = $source;
        $this->_layers = (is_string($layers) ? [$layers] : $layers);
        $this->_options = new ogr2ogr\Options();

        $this->_setCommand();
    }

    /**
     * @param string $name  Option name.
     * @param mixed  $value Option value.
     *
     * @return void
     */
    public function setOption(string $name, $value = true): void
    {
        $this->_options->{$name} = $value;

        $this->_setCommand();
    }

    /**
     * @return array
     */
    private function _setCommand(): array
    {
        $options = [];
        if ($this->_options->helpGeneral === true) {
            array_push($options, '--help-general');
        }
        if ($this->_options->skipfailures === true) {
            array_push($options, '-skipfailures');
        }
        if ($this->_options->append === true) {
            array_push($options, '-append');
        }
        if ($this->_options->update === true) {
            array_push($options, '-update');
        }
        if (!empty($this->_options->select)) {
            array_push($options, '-select', $this->_options->select);
        }
        if (!empty($this->_options->where)) {
            array_push($options, '-where', $this->_options->where);
        }
        if ($this->_options->progress === true) {
            array_push($options, '-progress');
        }
        if (!empty($this->_options->sql)) {
            array_push($options, '-sql', $this->_options->sql);
        }
        if (!empty($this->_options->dialect)) {
            array_push($options, '-dialect', $this->_options->dialect);
        }
        if ($this->_options->preserve_fid === true) {
            array_push($options, '-preserve_fid');
        }
        if (!empty($this->_options->fid)) {
            array_push($options, '-fid', $this->_options->fid);
        }
        if (!empty($this->_options->limit)) {
            array_push($options, '-limit', $this->_options->limit);
        }
        if (!empty($this->_options->spat)) {
            array_push($options, '-spat', $this->_options->spat);
        }
        if (!empty($this->_options->spat_srs)) {
            array_push($options, '-spat_srs', $this->_options->spat_srs);
        }
        if (!empty($this->_options->geomfield)) {
            array_push($options, '-geomfield', $this->_options->geomfield);
        }
        if (!empty($this->_options->a_srs)) {
            array_push($options, '-a_srs', $this->_options->a_srs);
        }
        if (!empty($this->_options->t_srs)) {
            array_push($options, '-t_srs', $this->_options->t_srs);
        }
        if (!empty($this->_options->s_srs)) {
            array_push($options, '-s_srs', $this->_options->s_srs);
        }
        if (!empty($this->_options->f)) {
            array_push($options, '-f', $this->_options->f);
        }
        if ($this->_options->overwrite === true) {
            array_push($options, '-overwrite');
        }
        if (!empty($this->_options->nln)) {
            array_push($options, '-nln', $this->_options->nln);
        }
        if (!empty($this->_options->nlt)) {
            array_push($options, '-nlt', $this->_options->nlt);
        }
        if (!empty($this->_options->dim)) {
            array_push($options, '-dim', $this->_options->dim);
        }
        if (!empty($this->_options->gt)) {
            array_push($options, '-gt', $this->_options->gt);
        }
        if (!empty($this->_options->clipsrc)) {
            array_push($options, '-clipsrc', $this->_options->clipsrc);
        }
        if (!empty($this->_options->clipsrcsql)) {
            array_push($options, '-clipsrcsql', $this->_options->clipsrcsql);
        }
        if (!empty($this->_options->clipsrclayer)) {
            array_push($options, '-clipsrclayer', $this->_options->clipsrclayer);
        }
        if (!empty($this->_options->clipsrcwhere)) {
            array_push($options, '-clipsrcwhere', $this->_options->clipsrcwhere);
        }
        if (!empty($this->_options->clipdst)) {
            array_push($options, '-clipdst', $this->_options->clipdst);
        }
        if (!empty($this->_options->clipdstsql)) {
            array_push($options, '-clipdstsql', $this->_options->clipdstsql);
        }
        if (!empty($this->_options->clipdstlayer)) {
            array_push($options, '-clipdstlayer', $this->_options->clipdstlayer);
        }
        if (!empty($this->_options->clipdstwhere)) {
            array_push($options, '-clipdstwhere', $this->_options->clipdstwhere);
        }
        if ($this->_options->wrapdatakline === true) {
            array_push($options, '-wrapdatakline');
        }
        if (!empty($this->_options->datelineoffset)) {
            array_push($options, '-datelineoffset', $this->_options->datelineoffset);
        }
        if (!empty($this->_options->simplify)) {
            array_push($options, '-simplify', $this->_options->simplify);
        }
        if (!empty($this->_options->segmentize)) {
            array_push($options, '-segmentize', $this->_options->segmentize);
        }
        if ($this->_options->addfields === true) {
            array_push($options, '-addfields');
        }
        if ($this->_options->unsetFid === true) {
            array_push($options, '-unsetFid');
        }
        if ($this->_options->relaxedFieldNameMatch === true) {
            array_push($options, '-relaxedFieldNameMatch');
        }
        if ($this->_options->forceNullable === true) {
            array_push($options, '-forceNullable');
        }
        if ($this->_options->unsetDefault === true) {
            array_push($options, '-unsetDefault');
        }
        if (!empty($this->_options->fieldTypeToString)) {
            array_push($options, '-fieldTypeToString', $this->_options->fieldTypeToString);
        }
        if ($this->_options->unsetFieldWidth === true) {
            array_push($options, '-unsetFieldWidth');
        }
        if (!empty($this->_options->mapFieldType)) {
            array_push($options, '-mapFieldType', $this->_options->mapFieldType);
        }
        if (!empty($this->_options->fieldmap)) {
            array_push($options, '-fieldmap', $this->_options->fieldmap);
        }
        if ($this->_options->splitlistfields === true) {
            array_push($options, '-splitlistfields');
        }
        if (!empty($this->_options->maxsubfields)) {
            array_push($options, '-maxsubfields', $this->_options->maxsubfields);
        }
        if ($this->_options->explodecollections === true) {
            array_push($options, '-explodecollections');
        }
        if (!empty($this->_options->zfield)) {
            array_push($options, '-zfield', $this->_options->zfield);
        }
        if (!empty($this->_options->gcp)) {
            array_push($options, '-gcp', $this->_options->gcp);
        }
        if (!empty($this->_options->order)) {
            array_push($options, '-order', $this->_options->order);
        }
        if ($this->_options->tps === true) {
            array_push($options, '-tps');
        }
        if ($this->_options->nomd === true) {
            array_push($options, '-nomd');
        }
        if (!empty($this->_options->mo)) {
            array_push($options, '-mo', $this->_options->mo);
        }
        if ($this->_options->noNativeData === true) {
            array_push($options, '-noNativeData');
        }

        if (!empty($this->_options->dsco) && is_array($this->_options->dsco)) {
            foreach ($this->_options->dsco as $name => $value) {
                array_push($options, '-dsco', sprintf('%s=%s', $name, $value));
            }
        }
        if (!empty($this->_options->lco) && is_array($this->_options->lco)) {
            foreach ($this->_options->lco as $name => $value) {
                array_push($options, '-lco', sprintf('%s=%s', $name, $value));
            }
        }
        if (!empty($this->_options->oo) && is_array($this->_options->oo)) {
            foreach ($this->_options->oo as $name => $value) {
                array_push($options, '-oo', sprintf('%s=%s', $name, $value));
            }
        }
        if (!empty($this->_options->doo) && is_array($this->_options->doo)) {
            foreach ($this->_options->doo as $name => $value) {
                array_push($options, '-doo', sprintf('%s=%s', $name, $value));
            }
        }

        $this->_command =[
            'ogr2ogr',
            ...$options,
            $this->_destination,
            $this->_source,
            ...$this->_layers
        ];

        return $this->_command;
    }

    /**
     * @return string
     */
    public function getCommand(): array
    {
        return $this->_command;
    }

    /**
     * @param callable|null $callback
     * @param array         $env      An array of additional env vars to set when running the process
     *
     * @throws ProcessFailedException if the process is not successful.
     *
     * @return string
     */
    public function run(?callable $callback = null, array $env = []): string
    {
        $process = new Process($this->_command);
        $process->mustRun($callback, $env);

        // executes after the command finishes
        if (!$process->isSuccessful()) {
            throw new ProcessFailedException($process);
        }

        return $process->getOutput();
    }
}