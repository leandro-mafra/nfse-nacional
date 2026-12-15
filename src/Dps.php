<?php

namespace Lmafra\NfseNacional;

/**
 * Class for RPS construction and validation of data
 *
 */

use DOMException;
use DOMNode;
use NFePHP\Common\DOMImproved as Dom;
use stdClass;


class Dps implements DpsInterface
{
    /**
     * @var stdClass
     */
    public $std;
    /**
     * @var DOMNode
     */
    protected $dps;
    /**
     * @var DOMNode
     */
    protected $evento;
    /**
     * @var string
     */
    protected $jsonschema;
    /**
     * @var Dom
     */
    protected $dom;
    private ?string $dpsId = null;
    private string $preId;

    /**
     * Constructor
     * @param stdClass|null $std
     * @throws DOMException
     */
    public function __construct(stdClass $std = null)
    {
        $this->init($std);
        $this->dom = new Dom('1.0', 'UTF-8');
        $this->dom->preserveWhiteSpace = false;
        $this->dom->formatOutput = false;
    }

    /**
     *
     * @param stdClass|null $dps
     */
    private function init(stdClass $dps = null)
    {
        if (!empty($dps)) {
            $this->std = $this->propertiesToLower($dps);
            if (empty($this->std->version)) {
                $this->std->version = '1.02';
            }
            //$ver = str_replace('.', '_', $this->std->version);
            //$this->jsonschema = realpath("../storage/jsonSchemes/v$ver/rps.schema");
            //$this->validInputData();
        }
    }

    public function render(stdClass $std = null)
    {
        if ($this->dom->hasChildNodes()) {
            $this->dom = new Dom('1.0', 'UTF-8');
            $this->dom->preserveWhiteSpace = false;
            $this->dom->formatOutput = false;
        }

        $this->init($std);
        $this->dps = $this->dom->createElement('DPS');
        if (isset($this->std->version)) {
            $this->dps->setAttribute('versao', $this->std->version);
        }
        $this->dps->setAttribute('xmlns', 'http://www.sped.fazenda.gov.br/nfse');

        $this->dpsId = null;
        if (!isset($this->std->infdps)) {
            $this->dom->appendChild($this->dps);
            return $this->dom->saveXML();
        }

        $infdps_inner = $this->dom->createElement('infDPS');
        if (isset($this->std->infdps->clocemi, $this->std->infdps->serie, $this->std->infdps->ndps)
            && (isset($this->std->infdps->prest->cnpj) || isset($this->std->infdps->prest->cpf))) {
            $infdps_inner->setAttribute('Id', $this->generateId());
        }

        foreach ([
            'tpamb' => 'tpAmb',
            'dhemi' => 'dhEmi',
            'veraplic' => 'verAplic',
            'serie' => 'serie',
            'ndps' => 'nDPS',
            'dcompet' => 'dCompet',
            'tpemit' => 'tpEmit',
        ] as $property => $element) {
            if (isset($this->std->infdps->{$property})) {
                $this->dom->addChild($infdps_inner, $element, $this->std->infdps->{$property}, true);
            }
        }
        if (isset($this->std->infdps->cmotivoemisti)) {
            $this->dom->addChild(
                $infdps_inner,
                'cMotivoEmisTI',
                $this->std->infdps->cmotivoemisti
            );
        }
        if (isset($this->std->infdps->finnfse)) {
            $this->dom->addChild(
                $infdps_inner,
                'finNFSe',
                $this->std->infdps->finnfse,
                true
            );
        }
        if (isset($this->std->infdps->tpnfsedebito)) {
            $this->dom->addChild(
                $infdps_inner,
                'tpNFSeDebito',
                $this->std->infdps->tpnfsedebito,
                true
            );
        }
        if (isset($this->std->infdps->tpnfsecredito)) {
            $this->dom->addChild(
                $infdps_inner,
                'tpNFSeCredito',
                $this->std->infdps->tpnfsecredito,
                true
            );
        }
        if (isset($this->std->infdps->chnfserej)) {
            $this->dom->addChild(
                $infdps_inner,
                'chNFSeRej',
                $this->std->infdps->chnfserej
            );
        }
        if (isset($this->std->infdps->clocemi)) {
            $this->dom->addChild(
                $infdps_inner,
                'cLocEmi',
                $this->std->infdps->clocemi,
                true
            );
        }

        if (isset($this->std->infdps->subst)) {
            $subst_inner = $this->dom->createElement('subst');
            $infdps_inner->appendChild($subst_inner);
            if (isset($this->std->infdps->subst->chsubstda)) {
                $this->dom->addChild(
                    $subst_inner,
                    'chSubstda',
                    $this->std->infdps->subst->chsubstda,
                    true
                );
            }
            if (isset($this->std->infdps->subst->cmotivo)) {
                $this->dom->addChild(
                    $subst_inner,
                    'cMotivo',
                    $this->std->infdps->subst->cmotivo,
                    true
                );
            }
            if (isset($this->std->infdps->subst->xmotivo)) {
                $this->dom->addChild(
                    $subst_inner,
                    'xMotivo',
                    $this->std->infdps->subst->xmotivo,
                    true
                );
            }
        }

        if (isset($this->std->infdps->prest)) {
            $prest_inner = $this->dom->createElement('prest');
            $infdps_inner->appendChild($prest_inner);
            if (isset($this->std->infdps->prest->cnpj)) {
                $this->dom->addChild(
                    $prest_inner,
                    'CNPJ',
                    $this->std->infdps->prest->cnpj,
                    true
                );
            }
            if (isset($this->std->infdps->prest->cpf)) {
                $this->dom->addChild(
                    $prest_inner,
                    'CPF',
                    $this->std->infdps->prest->cpf,
                    true
                );
            }
            if (isset($this->std->infdps->prest->nif)) {
                $this->dom->addChild(
                    $prest_inner,
                    'NIF',
                    $this->std->infdps->prest->nif,
                    true
                );
            }
            if (isset($this->std->infdps->prest->cnaonif)) {
                $this->dom->addChild(
                    $prest_inner,
                    'cNaoNIF',
                    $this->std->infdps->prest->cnaonif,
                    true
                );
            }
            if (isset($this->std->infdps->prest->caepf)) {
                $this->dom->addChild(
                    $prest_inner,
                    'CAEPF',
                    $this->std->infdps->prest->caepf,
                    true
                );
            }
            if (isset($this->std->infdps->prest->im)) {
                $this->dom->addChild(
                    $prest_inner,
                    'IM',
                    $this->std->infdps->prest->im,
                    true
                );
            }
            if (isset($this->std->infdps->prest->xnome)) {
                $this->dom->addChild(
                    $prest_inner,
                    'xNome',
                    $this->std->infdps->prest->xnome,
                    true
                );
            }
            if (isset($this->std->infdps->prest->end)) {
                $end_inner = $this->dom->createElement('end');
                $prest_inner->appendChild($end_inner);
                if (isset($this->std->infdps->prest->end->endnac)) {
                    $endnac_inner = $this->dom->createElement('endNac');
                    $end_inner->appendChild($endnac_inner);
                    if (isset($this->std->infdps->prest->end->endnac->cmun)) {
                        $this->dom->addChild(
                            $endnac_inner,
                            'cMun',
                            $this->std->infdps->prest->end->endnac->cmun,
                            true
                        );
                    }
                    if (isset($this->std->infdps->prest->end->endnac->cep)) {
                        $this->dom->addChild(
                            $endnac_inner,
                            'CEP',
                            $this->std->infdps->prest->end->endnac->cep,
                            true
                        );
                    }
                } elseif (isset($this->std->infdps->prest->end->endext)) {
                    $endext_inner = $this->dom->createElement('endExt');
                    $end_inner->appendChild($endext_inner);
                    if (isset($this->std->infdps->prest->end->endext->cpais)) {
                        $this->dom->addChild(
                            $endext_inner,
                            'cPais',
                            $this->std->infdps->prest->end->endext->cpais,
                            true
                        );
                    }
                    if (isset($this->std->infdps->prest->end->endext->cendpost)) {
                        $this->dom->addChild(
                            $endext_inner,
                            'cEndPost',
                            $this->std->infdps->prest->end->endext->cendpost,
                            true
                        );
                    }
                    if (isset($this->std->infdps->prest->end->endext->xcidade)) {
                        $this->dom->addChild(
                            $endext_inner,
                            'xCidade',
                            $this->std->infdps->prest->end->endext->xcidade,
                            true
                        );
                    }
                    if (isset($this->std->infdps->prest->end->endext->xestprovreg)) {
                        $this->dom->addChild(
                            $endext_inner,
                            'xEstProvReg',
                            $this->std->infdps->prest->end->endext->xestprovreg,
                            true
                        );
                    }
                }

                //                dd($this->std->infdps->prest->end);
                if (isset($this->std->infdps->prest->end->xlgr)) {
                    $this->dom->addChild(
                        $end_inner,
                        'xLgr',
                        $this->std->infdps->prest->end->xlgr,
                        true
                    );
                }
                if (isset($this->std->infdps->prest->end->nro)) {
                    $this->dom->addChild(
                        $end_inner,
                        'nro',
                        $this->std->infdps->prest->end->nro,
                        true
                    );
                }
                if (isset($this->std->infdps->prest->end->xcpl)) {
                    $this->dom->addChild(
                        $end_inner,
                        'xCpl',
                        $this->std->infdps->prest->end->xcpl
                    );
                }
                if (isset($this->std->infdps->prest->end->xbairro)) {
                    $this->dom->addChild(
                        $end_inner,
                        'xBairro',
                        $this->std->infdps->prest->end->xbairro,
                        true
                    );
                }
            }
            if (isset($this->std->infdps->prest->fone)) {
                $this->dom->addChild(
                    $prest_inner,
                    'fone',
                    $this->std->infdps->prest->fone
                );
            }
            if (isset($this->std->infdps->prest->email)) {
                $this->dom->addChild(
                    $prest_inner,
                    'email',
                    $this->std->infdps->prest->email
                );
            }

            if (isset($this->std->infdps->prest->regtrib)) {
                $regtrib_inner = $this->dom->createElement('regTrib');
                $prest_inner->appendChild($regtrib_inner);
                if (isset($this->std->infdps->prest->regtrib->opsimpnac)) {
                    $this->dom->addChild(
                        $regtrib_inner,
                        'opSimpNac',
                        $this->std->infdps->prest->regtrib->opsimpnac,
                        true
                    );
                }
                if (isset($this->std->infdps->prest->regtrib->regaptribsn)) {
                    $this->dom->addChild(
                        $regtrib_inner,
                        'regApTribSN',
                        $this->std->infdps->prest->regtrib->regaptribsn
                    );
                }
                if (isset($this->std->infdps->prest->regtrib->regapibscbssn)) {
                    $this->dom->addChild(
                        $regtrib_inner,
                        'regApIBSCBSSN',
                        $this->std->infdps->prest->regtrib->regapibscbssn
                    );
                }
                if (isset($this->std->infdps->prest->regtrib->regesptrib)) {
                    $this->dom->addChild(
                        $regtrib_inner,
                        'regEspTrib',
                        $this->std->infdps->prest->regtrib->regesptrib,
                        true
                    );
                }
            }

        }
        if (isset($this->std->infdps->toma)) {
            $toma_inner = $this->dom->createElement('toma');
            $infdps_inner->appendChild($toma_inner);
            if (isset($this->std->infdps->toma->cnpj)) {
                $this->dom->addChild(
                    $toma_inner,
                    'CNPJ',
                    $this->std->infdps->toma->cnpj,
                    true
                );
            }
            if (isset($this->std->infdps->toma->cpf)) {
                $this->dom->addChild(
                    $toma_inner,
                    'CPF',
                    $this->std->infdps->toma->cpf,
                    true
                );
            }
            if (isset($this->std->infdps->toma->nif)) {
                $this->dom->addChild(
                    $toma_inner,
                    'NIF',
                    $this->std->infdps->toma->nif,
                    true
                );
            }
            if (isset($this->std->infdps->toma->cnaonif)) {
                $this->dom->addChild(
                    $toma_inner,
                    'cNaoNIF',
                    $this->std->infdps->toma->cnaonif,
                    true
                );
            }
            if (isset($this->std->infdps->toma->caepf)) {
                $this->dom->addChild(
                    $toma_inner,
                    'CAEPF',
                    $this->std->infdps->toma->caepf,
                    true
                );
            }
            if (isset($this->std->infdps->toma->im)) {
                $this->dom->addChild(
                    $toma_inner,
                    'IM',
                    $this->std->infdps->toma->im,
                    true
                );
            }
            if (isset($this->std->infdps->toma->xnome)) {
                $this->dom->addChild(
                    $toma_inner,
                    'xNome',
                    $this->std->infdps->toma->xnome,
                    true
                );
            }
            if (isset($this->std->infdps->toma->end)) {
                $end_inner = $this->dom->createElement('end');
                $toma_inner->appendChild($end_inner);
                if (isset($this->std->infdps->toma->end->endnac)) {
                    $endnac_inner = $this->dom->createElement('endNac');
                    $end_inner->appendChild($endnac_inner);
                    if (isset($this->std->infdps->toma->end->endnac->cmun)) {
                        $this->dom->addChild(
                            $endnac_inner,
                            'cMun',
                            $this->std->infdps->toma->end->endnac->cmun,
                            true
                        );
                    }
                    if (isset($this->std->infdps->toma->end->endnac->cep)) {
                        $this->dom->addChild(
                            $endnac_inner,
                            'CEP',
                            $this->std->infdps->toma->end->endnac->cep,
                            true
                        );
                    }
                } elseif (isset($this->std->infdps->toma->end->endext)) {
                    $endext_inner = $this->dom->createElement('endExt');
                    $end_inner->appendChild($endext_inner);
                    if (isset($this->std->infdps->toma->end->endext->cpais)) {
                        $this->dom->addChild(
                            $endext_inner,
                            'cPais',
                            $this->std->infdps->toma->end->endext->cpais,
                            true
                        );
                    }
                    if (isset($this->std->infdps->toma->end->endext->cendpost)) {
                        $this->dom->addChild(
                            $endext_inner,
                            'cEndPost',
                            $this->std->infdps->toma->end->endext->cendpost,
                            true
                        );
                    }
                    if (isset($this->std->infdps->toma->end->endext->xcidade)) {
                        $this->dom->addChild(
                            $endext_inner,
                            'xCidade',
                            $this->std->infdps->toma->end->endext->xcidade,
                            true
                        );
                    }
                    if (isset($this->std->infdps->toma->end->endext->xestprovreg)) {
                        $this->dom->addChild(
                            $endext_inner,
                            'xEstProvReg',
                            $this->std->infdps->toma->end->endext->xestprovreg,
                            true
                        );
                    }
                }
                if (isset($this->std->infdps->toma->end->xlgr)) {
                    $this->dom->addChild(
                        $end_inner,
                        'xLgr',
                        $this->std->infdps->toma->end->xlgr,
                        true
                    );
                }
                if (isset($this->std->infdps->toma->end->nro)) {
                    $this->dom->addChild(
                        $end_inner,
                        'nro',
                        $this->std->infdps->toma->end->nro,
                        true
                    );
                }
                if (isset($this->std->infdps->toma->end->xcpl)) {
                    $this->dom->addChild(
                        $end_inner,
                        'xCpl',
                        $this->std->infdps->toma->end->xcpl,
                        false
                    );
                }
                if (isset($this->std->infdps->toma->end->xbairro)) {
                    $this->dom->addChild(
                        $end_inner,
                        'xBairro',
                        $this->std->infdps->toma->end->xbairro,
                        true
                    );
                }
            }
            if (isset($this->std->infdps->toma->fone)) {
                $this->dom->addChild(
                    $toma_inner,
                    'fone',
                    $this->std->infdps->toma->fone
                );
            }
            if (isset($this->std->infdps->toma->email)) {
                $this->dom->addChild(
                    $toma_inner,
                    'email',
                    $this->std->infdps->toma->email
                );
            }
        }

        if (isset($this->std->infdps->inddest)){
            $this->dom->addChild(
                $infdps_inner,
                'indDest',
                $this->std->infdps->inddest,
                true
            );
        }
        if (isset($this->std->infdps->dest)) {
            $this->addPerson($infdps_inner, 'dest', $this->std->infdps->dest);
        }

        //TODO Fazer grupo interm
        //if (isset($this->std->interm)) {
        //    $interm_inner = $this->dom->createElement('interm');
        //    $infdps_inner->appendChild($interm_inner);
        //}

        if (isset($this->std->infdps->serv)) {
            $serv_inner = $this->dom->createElement('serv');
            $infdps_inner->appendChild($serv_inner);

            if (isset($this->std->infdps->serv->locprest)) {
                $locprest_inner = $this->dom->createElement('locPrest');
                $serv_inner->appendChild($locprest_inner);
                if (isset($this->std->infdps->serv->locprest->clocprestacao)) {
                    $this->dom->addChild(
                        $locprest_inner,
                        'cLocPrestacao',
                        $this->std->infdps->serv->locprest->clocprestacao,
                        true
                    );
                }
                if (isset($this->std->infdps->serv->locprest->cpaisprestacao)) {
                    $this->dom->addChild(
                        $locprest_inner,
                        'cPaisPrestacao',
                        $this->std->infdps->serv->locprest->cpaisprestacao,
                        true
                    );
                }
            }

            if (isset($this->std->infdps->serv->cserv)) {
                $cserv_inner = $this->dom->createElement('cServ');
                $serv_inner->appendChild($cserv_inner);

                if (isset($this->std->infdps->serv->cserv->ctribnac)) {
                    $this->dom->addChild(
                        $cserv_inner,
                        'cTribNac',
                        $this->std->infdps->serv->cserv->ctribnac,
                        true
                    );
                }
                if (isset($this->std->infdps->serv->cserv->ctribmun)) {
                    $this->dom->addChild(
                        $cserv_inner,
                        'cTribMun',
                        $this->std->infdps->serv->cserv->ctribmun,
                        true
                    );
                }
                if (isset($this->std->infdps->serv->cserv->cnbs)) {
                    $this->dom->addChild(
                        $cserv_inner,
                        'cNBS',
                        $this->std->infdps->serv->cserv->cnbs,
                        true
                    );
                }
                if (isset($this->std->infdps->serv->cserv->catvsn)) {
                    $this->dom->addChild(
                        $cserv_inner,
                        'cAtvSN',
                        $this->std->infdps->serv->cserv->catvsn,
                        true
                    );
                }
                if (isset($this->std->infdps->serv->cserv->cintcontrib)) {
                    $this->dom->addChild(
                        $cserv_inner,
                        'cIntContrib',
                        $this->std->infdps->serv->cserv->cintcontrib,
                        true
                    );
                }
                if (isset($this->std->infdps->serv->cserv->xdescserv)) {
                    $this->dom->addChild(
                        $cserv_inner,
                        'xDescServ',
                        $this->std->infdps->serv->cserv->xdescserv,
                        true
                    );
                }
            }

            //grupo comExt
            if (isset($this->std->infdps->serv->comext)) {
                $comext_inner = $this->dom->createElement('comExt');
                $serv_inner->appendChild($comext_inner);

                if (isset($this->std->infdps->serv->comext->mdprestacao)) {
                    $this->dom->addChild(
                        $comext_inner,
                        'mdPrestacao',
                        $this->std->infdps->serv->comext->mdprestacao
                    );
                }

                if (isset($this->std->infdps->serv->comext->vincprest)) {
                    $this->dom->addChild(
                        $comext_inner,
                        'vincPrest',
                        $this->std->infdps->serv->comext->vincprest
                    );
                }

                if (isset($this->std->infdps->serv->comext->tpmoeda)) {
                    $this->dom->addChild(
                        $comext_inner,
                        'tpMoeda',
                        $this->std->infdps->serv->comext->tpmoeda
                    );
                }

                if (isset($this->std->infdps->serv->comext->nfatura)) {
                    $this->dom->addChild(
                        $comext_inner,
                        'nFatura',
                        $this->std->infdps->serv->comext->nfatura
                    );
                }

                if (isset($this->std->infdps->serv->comext->vfatura)) {
                    $this->dom->addChild(
                        $comext_inner,
                        'vFatura',
                        $this->std->infdps->serv->comext->vfatura
                    );
                }

                if (isset($this->std->infdps->serv->comext->mecafcomexp)) {
                    $this->dom->addChild(
                        $comext_inner,
                        'mecAFComexP',
                        $this->std->infdps->serv->comext->mecafcomexp
                    );
                }

                if (isset($this->std->infdps->serv->comext->mecafcomext)) {
                    $this->dom->addChild(
                        $comext_inner,
                        'mecAFComexT',
                        $this->std->infdps->serv->comext->mecafcomext
                    );
                }

                if (isset($this->std->infdps->serv->comext->movtempbens)) {
                    $this->dom->addChild(
                        $comext_inner,
                        'movTempBens',
                        $this->std->infdps->serv->comext->movtempbens
                    );
                }

                if (isset($this->std->infdps->serv->comext->nduimp)) {
                    $this->dom->addChild(
                        $comext_inner,
                        'nDUIMP',
                        $this->std->infdps->serv->comext->nduimp
                    );
                }

                if (isset($this->std->infdps->serv->comext->ndue)) {
                    $this->dom->addChild(
                        $comext_inner,
                        'nDUE',
                        $this->std->infdps->serv->comext->ndue
                    );
                }

                if (isset($this->std->infdps->serv->comext->mdic)) {
                    $this->dom->addChild(
                        $comext_inner,
                        'mdic',
                        $this->std->infdps->serv->comext->mdic
                    );
                }

                if (isset($this->std->infdps->serv->comext->ncontcambio)) {
                    $this->dom->addChild(
                        $comext_inner,
                        'nContCambio',
                        $this->std->infdps->serv->comext->ncontcambio
                    );
                }

            }

            // tags obra
            if(isset($this->std->infdps->serv->obra)) {
                $obra_inner = $this->dom->createElement('obra');
                $serv_inner->appendChild($obra_inner);
                if(isset($this->std->infdps->serv->obra->inscimobfisc)) {
                    $this->dom->addChild(
                        $obra_inner,
                        'inscImobFisc',
                        $this->std->infdps->serv->obra->inscimobfisc,
                        true
                    );
                }

                if(isset($this->std->infdps->serv->obra->cobra)) {
                    $this->dom->addChild(
                        $obra_inner,
                        'cObra',
                        $this->std->infdps->serv->obra->cobra,
                        true
                    );
                }

                if(isset($this->std->infdps->serv->obra->ccib)) {
                    $this->dom->addChild(
                        $obra_inner,
                        'cCIB',
                        $this->std->infdps->serv->obra->ccib,
                        true
                    );
                }

                if(isset($this->std->infdps->serv->obra->end)) {
                    $end_obra_inner = $this->dom->createElement('end');
                    $obra_inner->appendChild($end_obra_inner);

                    if (isset($this->std->infdps->serv->obra->end->cep)) {
                        $this->dom->addChild(
                            $end_obra_inner,
                            'CEP',
                            $this->std->infdps->serv->obra->end->cep,
                            true
                        );
                    }

                    if(isset($this->std->infdps->serv->obra->end->endext)){
                        $endext_obra_inner = $this->dom->createElement('endExt');
                        $end_obra_inner->appendChild($endext_obra_inner);

                        if(isset($this->std->infdps->serv->obra->end->endext->cendpost)){
                            $this->dom->addChild(
                                $endext_obra_inner,
                                'cEndPost',
                                $this->std->infdps->serv->obra->end->endext->cendpost,
                                true
                            );
                        }

                        if(isset($this->std->infdps->serv->obra->end->endext->xcidade)){
                            $this->dom->addChild(
                                $endext_obra_inner,
                                'xCidade',
                                $this->std->infdps->serv->obra->end->endext->xcidade,
                                true
                            );
                        }

                        if(isset($this->std->infdps->serv->obra->end->endext->xestprovreg)){
                            $this->dom->addChild(
                                $endext_obra_inner,
                                'xEstProvReg',
                                $this->std->infdps->serv->obra->end->endext->xestprovreg,
                                true
                            );
                        }
                    }

                    if (isset($this->std->infdps->serv->obra->end->xlgr)) {
                        $this->dom->addChild(
                            $end_obra_inner,
                            'xLgr',
                            $this->std->infdps->serv->obra->end->xlgr,
                            true
                        );
                    }

                    if (isset($this->std->infdps->serv->obra->end->nro)) {
                        $this->dom->addChild(
                            $end_obra_inner,
                            'nro',
                            $this->std->infdps->serv->obra->end->nro,
                            true
                        );
                    }

                    if (isset($this->std->infdps->serv->obra->end->xcpl)) {
                        $this->dom->addChild(
                            $end_obra_inner,
                            'xCpl',
                            $this->std->infdps->serv->obra->end->xcpl,
                            true
                        );
                    }

                    if (isset($this->std->infdps->serv->obra->end->xbairro)) {
                        $this->dom->addChild(
                            $end_obra_inner,
                            'xBairro',
                            $this->std->infdps->serv->obra->end->xbairro,
                            true
                        );
                    }
                }
            }

            //TODO Fazer grupo lsadppu
            if (isset($this->std->infdps->serv->atvevento)) {
                $atvEvento_inner = $this->dom->createElement('atvEvento');
                $serv_inner->appendChild($atvEvento_inner);

                // Campo: xNome
                if (isset($this->std->infdps->serv->atvevento->xnome)) {
                    $this->dom->addChild(
                        $atvEvento_inner,
                        'xNome',
                        $this->std->infdps->serv->atvevento->xnome,
                        true
                    );
                }

                // Campo: dtIni
                if (isset($this->std->infdps->serv->atvevento->dtini)) {
                    $this->dom->addChild(
                        $atvEvento_inner,
                        'dtIni',
                        $this->std->infdps->serv->atvevento->dtini,
                        true
                    );
                }

                // Campo: dtFim
                if (isset($this->std->infdps->serv->atvevento->dtfim)) {
                    $this->dom->addChild(
                        $atvEvento_inner,
                        'dtFim',
                        $this->std->infdps->serv->atvevento->dtfim,
                        true
                    );
                }

                // Endereço do evento
                if (isset($this->std->infdps->serv->atvevento->end)) {
                    $end_evento_inner = $this->dom->createElement('end');
                    $atvEvento_inner->appendChild($end_evento_inner);

                    if (isset($this->std->infdps->serv->atvevento->end->cep)) {
                        $this->dom->addChild(
                            $end_evento_inner,
                            'CEP',
                            $this->std->infdps->serv->atvevento->end->cep,
                            true
                        );
                    }

                    if (isset($this->std->infdps->serv->atvevento->end->xlgr)) {
                        $this->dom->addChild(
                            $end_evento_inner,
                            'xLgr',
                            $this->std->infdps->serv->atvevento->end->xlgr,
                            true
                        );
                    }

                    if (isset($this->std->infdps->serv->atvevento->end->nro)) {
                        $this->dom->addChild(
                            $end_evento_inner,
                            'nro',
                            $this->std->infdps->serv->atvevento->end->nro,
                            true
                        );
                    }

                    if (isset($this->std->infdps->serv->atvevento->end->xbairro)) {
                        $this->dom->addChild(
                            $end_evento_inner,
                            'xBairro',
                            $this->std->infdps->serv->atvevento->end->xbairro,
                            true
                        );
                    }
                }
            }
            //TODO Fazer grupo explRod


            // Grupo de informações complementares disponível para todos os serviços prestados
            if (isset($this->std->infdps->serv->infocompl->iddoctec)) {
                if (!isset($infocompl_inner)) {
                    $infocompl_inner = $this->dom->createElement('infoCompl');
                    $serv_inner->appendChild($infocompl_inner);
                }
                if (isset($this->std->infdps->serv->infocompl->iddoctec)) {
                    $this->dom->addChild(
                        $infocompl_inner,
                        'idDocTec',
                        $this->std->infdps->serv->infocompl->iddoctec,
                        true
                    );
                }
            }
            if (isset($this->std->infdps->serv->infocompl->docref)) {
                if (!isset($infocompl_inner)) {
                    $infocompl_inner = $this->dom->createElement('infoCompl');
                    $serv_inner->appendChild($infocompl_inner);
                }
                if (isset($this->std->infdps->serv->infocompl->docref)) {
                    $this->dom->addChild(
                        $infocompl_inner,
                        'docRef',
                        $this->std->infdps->serv->infocompl->docref,
                        true
                    );
                }
            }
            if (isset($this->std->infdps->serv->infocompl->xped)) {
                if (!isset($infocompl_inner)) {
                    $infocompl_inner = $this->dom->createElement('infoCompl');
                    $serv_inner->appendChild($infocompl_inner);
                }
                if (isset($this->std->infdps->serv->infocompl->xped)) {
                    $this->dom->addChild(
                        $infocompl_inner,
                        'xPed',
                        $this->std->infdps->serv->infocompl->xped,
                        true
                    );
                }
            }
            if (isset($this->std->infdps->serv->infocompl->gitemped->xitemped)) {
                if (!isset($infocompl_inner)) {
                    $infocompl_inner = $this->dom->createElement('infoCompl');
                    $serv_inner->appendChild($infocompl_inner);
                }
                $gItemPed_inner = $this->dom->createElement('gItemPed');
                $infocompl_inner->appendChild($gItemPed_inner);
                if (isset($this->std->infdps->serv->infocompl->gitemped->xitemped)) {
                    $this->dom->addChild(
                        $gItemPed_inner,
                        'xItemPed',
                        $this->std->infdps->serv->infocompl->gitemped->xitemped,
                        true
                    );
                }
            }
            if (isset($this->std->infdps->serv->infocompl->xinfcomp)) {
                if (!isset($infocompl_inner)) {
                    $infocompl_inner = $this->dom->createElement('infoCompl');
                    $serv_inner->appendChild($infocompl_inner);
                }
                if (isset($this->std->infdps->serv->infocompl->xinfcomp)) {
                    $this->dom->addChild(
                        $infocompl_inner,
                        'xInfComp',
                        $this->std->infdps->serv->infocompl->xinfcomp,
                        true
                    );
                }
            }
        }

        if (isset($this->std->infdps->valores)) {
            $valores_inner = $this->dom->createElement('valores');
            $infdps_inner->appendChild($valores_inner);
            if (isset($this->std->infdps->valores->vservprest)) {
                $vservprest_inner = $this->dom->createElement('vServPrest');
                $valores_inner->appendChild($vservprest_inner);

                if (isset($this->std->infdps->valores->vservprest->vreceb)) {
                    $this->dom->addChild(
                        $vservprest_inner,
                        'vReceb',
                        $this->std->infdps->valores->vservprest->vreceb
                    );
                }
                if (isset($this->std->infdps->valores->vservprest->vserv)) {
                    $this->dom->addChild(
                        $vservprest_inner,
                        'vServ',
                        $this->std->infdps->valores->vservprest->vserv,
                        true
                    );
                }
            }

            //TODO Fazer grupo vDescCondIncond
    		// Grupo vDescCondIncond (dentro de <valores>)
    		$vDescIncond = $this->std->infdps->valores->vdesccondincond->vdescincond ?? null;
    		$vDescCond   = $this->std->infdps->valores->vdesccondincond->vdesccond   ?? null;

    		// regra: considera vazio se null, string vazia, ou "0.00" (ajuste se quiser manter 0.00)
    		$temDescIncond = ($vDescIncond !== null && $vDescIncond !== '' && $vDescIncond !== '0.00');
    		$temDescCond   = ($vDescCond   !== null && $vDescCond   !== '' && $vDescCond   !== '0.00');

    		if ($temDescIncond || $temDescCond) {
    			$descontos_inner = $this->dom->createElement('vDescCondIncond');
    			$valores_inner->appendChild($descontos_inner);

                if ($vDescIncond !== null) {
                    $this->dom->addChild($descontos_inner, 'vDescIncond', $vDescIncond, false);
                }
                if ($vDescCond !== null) {
                    $this->dom->addChild($descontos_inner, 'vDescCond', $vDescCond, false);
                }
    		}

            if (isset($this->std->infdps->valores->vajustebc)) {
                $vajustebc_inner = $this->dom->createElement('vAjusteBC');
                $valores_inner->appendChild($vajustebc_inner);

                if (isset($this->std->infdps->valores->vajustebc->pajustebcissqn)) {
                    $this->dom->addChild(
                        $vajustebc_inner,
                        'pAjusteBCISSQN',
                        $this->std->infdps->valores->vajustebc->pajustebcissqn,
                        true
                    );
                }

                if (isset($this->std->infdps->valores->vajustebc->vajustebcissqn)) {
                    $this->dom->addChild(
                        $vajustebc_inner,
                        'vAjusteBCISSQN',
                        $this->std->infdps->valores->vajustebc->vajustebcissqn,
                        true
                    );
                }

                if (isset($this->std->infdps->valores->vajustebc->documentos->docajustebc)) {
                    $documentos_inner = $this->dom->createElement('documentos');
                    $vajustebc_inner->appendChild($documentos_inner);
                    foreach ($this->std->infdps->valores->vajustebc->documentos->docajustebc as $documento) {
                        $documento = $this->propertiesToLower($documento);
                        $docajustebc_inner = $this->dom->createElement('docAjusteBC');
                        $documentos_inner->appendChild($docajustebc_inner);

                        foreach ([
                            'tpajustebc' => 'tpAjusteBC',
                            'xtpajustebc' => 'xTpAjusteBC',
                            'vtotdoc' => 'vTotDoc',
                            'vajusteaplic' => 'vAjusteAplic',
                            'dtemidoc' => 'dtEmiDoc',
                            'dtcompdoc' => 'dtCompDoc',
                        ] as $property => $element) {
                            if (isset($documento->{$property})) {
                                $this->dom->addChild($docajustebc_inner, $element, $documento->{$property});
                            }
                        }

                        foreach ([
                            'dfenacional' => ['tipochavedfe' => 'tipoChaveDFe', 'xtipochavedfe' => 'xTipoChaveDFe', 'chavedfe' => 'chaveDFe'],
                            'docfiscaloutro' => ['cmundocfiscal' => 'cMunDocFiscal', 'ndocfiscal' => 'nDocFiscal', 'xdocfiscal' => 'xDocFiscal'],
                            'docoutro' => ['ndoc' => 'nDoc', 'xdoc' => 'xDoc'],
                        ] as $property => $elements) {
                            if (!isset($documento->{$property})) {
                                continue;
                            }
                            $groupName = [
                                'dfenacional' => 'dFeNacional',
                                'docfiscaloutro' => 'docFiscalOutro',
                                'docoutro' => 'docOutro',
                            ][$property];
                            $group = $this->dom->createElement($groupName);
                            $docajustebc_inner->appendChild($group);
                            foreach ($elements as $field => $element) {
                                if (isset($documento->{$property}->{$field})) {
                                    $this->dom->addChild($group, $element, $documento->{$property}->{$field});
                                }
                            }
                        }

                        if (isset($documento->fornec)) {
                            $this->addPerson($docajustebc_inner, 'fornec', $documento->fornec);
                        }
                    }
                }

                if (isset($this->std->infdps->valores->vajustebc->vajustebcibscbscomext)) {
                    $this->dom->addChild(
                        $vajustebc_inner,
                        'vAjusteBCIBSCBSComExt',
                        $this->std->infdps->valores->vajustebc->vajustebcibscbscomext
                    );
                }
            }


            //TODO Fazer grupo vDedRed

            if (isset($this->std->infdps->valores->trib)) {
                $trib_inner = $this->dom->createElement('trib');
                $valores_inner->appendChild($trib_inner);

                if (isset($this->std->infdps->valores->trib->tribmun)) {
                    $tribmun_inner = $this->dom->createElement('tribMun');
                    $trib_inner->appendChild($tribmun_inner);

                    if (isset($this->std->infdps->valores->trib->tribmun->tribissqn)) {
                        $this->dom->addChild(
                            $tribmun_inner,
                            'tribISSQN',
                            $this->std->infdps->valores->trib->tribmun->tribissqn,
                            true
                        );
                    }

                    if(
                        isset($this->std->infdps->valores->trib->tribmun->cpaisresult) &&
                        isset($this->std->infdps->valores->trib->tribmun->tribissqn) &&
                        $this->std->infdps->valores->trib->tribmun->tribissqn == 3
                    ){
                        if (isset($this->std->infdps->valores->trib->tribmun->cpaisresult)) {
                            $this->dom->addChild(
                                $tribmun_inner,
                                'cPaisResult',
                                $this->std->infdps->valores->trib->tribmun->cpaisresult,
                                true
                            );
                        }
                    }

                    if (isset($this->std->infdps->valores->trib->tribmun->tpretissqn)) {
                        $this->dom->addChild(
                            $tribmun_inner,
                            'tpRetISSQN',
                            $this->std->infdps->valores->trib->tribmun->tpretissqn,
                            true
                        );
                    }

                    if (isset($this->std->infdps->valores->trib->tribmun->paliq)) {
                        $this->dom->addChild(
                            $tribmun_inner,
                            'pAliq',
                            $this->std->infdps->valores->trib->tribmun->paliq,
                            true
                        );
                    }
                }


                if (isset($this->std->infdps->valores->trib->tribfed)) {
                    $tribfed_inner = $this->dom->createElement('tribFed');
                    $trib_inner->appendChild($tribfed_inner);
                    if (isset($this->std->infdps->valores->trib->tribfed->piscofins)) {
                        $piscofins_inner = $this->dom->createElement('piscofins');
                        $tribfed_inner->appendChild($piscofins_inner);

                        if (isset($this->std->infdps->valores->trib->tribfed->piscofins->cst)) {
                            $this->dom->addChild(
                                $piscofins_inner,
                                'CST',
                                $this->std->infdps->valores->trib->tribfed->piscofins->cst,
                                true
                            );
                        }
                        if (isset($this->std->infdps->valores->trib->tribfed->piscofins->vbcpiscofins)) {
                            $this->dom->addChild(
                                $piscofins_inner,
                                'vBCPisCofins',
                                $this->std->infdps->valores->trib->tribfed->piscofins->vbcpiscofins
                            );
                        }
                        if (isset($this->std->infdps->valores->trib->tribfed->piscofins->paliqpis)) {
                            $this->dom->addChild(
                                $piscofins_inner,
                                'pAliqPis',
                                $this->std->infdps->valores->trib->tribfed->piscofins->paliqpis
                            );
                        }
                        if (isset($this->std->infdps->valores->trib->tribfed->piscofins->paliqcofins)) {
                            $this->dom->addChild(
                                $piscofins_inner,
                                'pAliqCofins',
                                $this->std->infdps->valores->trib->tribfed->piscofins->paliqcofins
                            );
                        }
                        if (isset($this->std->infdps->valores->trib->tribfed->piscofins->vpis)) {
                            $this->dom->addChild(
                                $piscofins_inner,
                                'vPis',
                                $this->std->infdps->valores->trib->tribfed->piscofins->vpis
                            );
                        }
                        if (isset($this->std->infdps->valores->trib->tribfed->piscofins->vcofins)) {
                            $this->dom->addChild(
                                $piscofins_inner,
                                'vCofins',
                                $this->std->infdps->valores->trib->tribfed->piscofins->vcofins
                            );
                        }
                        if (isset($this->std->infdps->valores->trib->tribfed->piscofins->tpretpiscofins)) {
                            $this->dom->addChild(
                                $piscofins_inner,
                                'tpRetPisCofins',
                                $this->std->infdps->valores->trib->tribfed->piscofins->tpretpiscofins
                            );
                        }
                    }
                    if (isset($this->std->infdps->valores->trib->tribfed->vretcp)) {
                        $this->dom->addChild(
                            $tribfed_inner,
                            'vRetCP',
                            $this->std->infdps->valores->trib->tribfed->vretcp
                        );
                    }
                    if (isset($this->std->infdps->valores->trib->tribfed->vretirrf)) {
                        $this->dom->addChild(
                            $tribfed_inner,
                            'vRetIRRF',
                            $this->std->infdps->valores->trib->tribfed->vretirrf
                        );
                    }
                    if (isset($this->std->infdps->valores->trib->tribfed->vretcsll)) {
                        $this->dom->addChild(
                            $tribfed_inner,
                            'vRetCSLL',
                            $this->std->infdps->valores->trib->tribfed->vretcsll
                        );
                    }
                }

                if (isset($this->std->infdps->valores->trib->tottrib)) {
                    $tottrib_inner = $this->dom->createElement('totTrib');
                    $trib_inner->appendChild($tottrib_inner);

                    if (isset($this->std->infdps->valores->trib->tottrib->vtottrib)) {
                        $vtottrib_inner = $this->dom->createElement('vTotTrib');
                        $tottrib_inner->appendChild($vtottrib_inner);
                        if (isset($this->std->infdps->valores->trib->tottrib->vtottrib->vtottribfed)) {
                            $this->dom->addChild(
                                $vtottrib_inner,
                                'vTotTribFed',
                                $this->std->infdps->valores->trib->tottrib->vtottrib->vtottribfed
                            );
                        }
                        if (isset($this->std->infdps->valores->trib->tottrib->vtottrib->vtottribest)) {
                            $this->dom->addChild(
                                $vtottrib_inner,
                                'vTotTribEst',
                                $this->std->infdps->valores->trib->tottrib->vtottrib->vtottribest
                            );
                        }
                        if (isset($this->std->infdps->valores->trib->tottrib->vtottrib->vtottribmun)) {
                            $this->dom->addChild(
                                $vtottrib_inner,
                                'vTotTribMun',
                                $this->std->infdps->valores->trib->tottrib->vtottrib->vtottribmun
                            );
                        }
                    }
                    if (isset($this->std->infdps->valores->trib->tottrib->ptottrib)) {
                        $ptottrib_inner = $this->dom->createElement('pTotTrib');
                        $tottrib_inner->appendChild($ptottrib_inner);

                        if (isset($this->std->infdps->valores->trib->tottrib->ptottrib->ptottribfed)) {
                            $this->dom->addChild(
                                $ptottrib_inner,
                                'pTotTribFed',
                                $this->std->infdps->valores->trib->tottrib->ptottrib->ptottribfed
                            );
                        }
                        if (isset($this->std->infdps->valores->trib->tottrib->ptottrib->ptottribest)) {
                            $this->dom->addChild(
                                $ptottrib_inner,
                                'pTotTribEst',
                                $this->std->infdps->valores->trib->tottrib->ptottrib->ptottribest
                            );
                        }
                        if (isset($this->std->infdps->valores->trib->tottrib->ptottrib->ptottribmun)) {
                            $this->dom->addChild(
                                $ptottrib_inner,
                                'pTotTribMun',
                                $this->std->infdps->valores->trib->tottrib->ptottrib->ptottribmun
                            );
                        }
                    }

                    if (isset($this->std->infdps->valores->trib->tottrib->indtottrib)) {
                        $this->dom->addChild(
                            $tottrib_inner,
                            'indTotTrib',
                            $this->std->infdps->valores->trib->tottrib->indtottrib
                        );
                    }
                    if (isset($this->std->infdps->valores->trib->tottrib->ptottribsn)) {
                        $this->dom->addChild(
                            $tottrib_inner,
                            'pTotTribSN',
                            $this->std->infdps->valores->trib->tottrib->ptottribsn
                        );
                    }
                }
            }
        }

       //Grupos de IBS/CBS
       if (isset($this->std->infdps->ibscbs)) {
           $ibscbs_inner = $this->dom->createElement('IBSCBS');
           $infdps_inner->appendChild($ibscbs_inner);
            // if (isset($this->std->infdps->ibscbs->finnfse)) {
            //     $this->dom->addChild(
            //         $ibscbs_inner,
            //         'finNFSe',
            //         $this->std->infdps->ibscbs->finnfse,
            //         true
            //     );
            // }
            if (isset($this->std->infdps->ibscbs->cindop)) {
                $this->dom->addChild(
                    $ibscbs_inner,
                    'cIndOp',
                    $this->std->infdps->ibscbs->cindop,
                    true
                );
            }
           if (isset($this->std->infdps->ibscbs->indzfmalc)) {
                $this->dom->addChild(
                    $ibscbs_inner,
                    'indZFMALC',
                    $this->std->infdps->ibscbs->indzfmalc
                );
           }
           if (isset($this->std->infdps->ibscbs->tpoper)) {
               $this->dom->addChild(
                   $ibscbs_inner,
                   'tpOper',
                   $this->std->infdps->ibscbs->tpoper
               );
           }
           //Grupo de NFS-e referenciadas.
           if (isset($this->std->infdps->ibscbs->grefnfse)) {
               $gRefNFSe_inner = $this->dom->createElement('gRefNFSe');
               $ibscbs_inner->appendChild($gRefNFSe_inner);
               if (isset($this->std->infdps->ibscbs->grefnfse->refnfse)) {
                   $this->dom->addChild(
                       $gRefNFSe_inner,
                       'refNFSe',
                       $this->std->infdps->ibscbs->grefnfse->refnfse,
                       true
                   );
               }
           }
           if (isset($this->std->infdps->ibscbs->tpentegov)) {
               $this->dom->addChild(
                   $ibscbs_inner,
                   'tpEnteGov',
                   $this->std->infdps->ibscbs->tpentegov
               );
           }
           if (isset($this->std->infdps->ibscbs->indDoacao)) {
               $this->dom->addChild(
                   $ibscbs_inner,
                   'indDoacao',
                   $this->std->infdps->ibscbs->indDoacao
               );
           }
           if (isset($this->std->infdps->ibscbs->dest)) {
               $ibscbs_dest_inner = $this->dom->createElement('dest');
               $ibscbs_inner->appendChild($ibscbs_dest_inner);
               if (isset($this->std->infdps->ibscbs->dest->cnpj)) {
                   $this->dom->addChild(
                       $ibscbs_dest_inner,
                       'CNPJ',
                       $this->std->infdps->ibscbs->dest->cnpj,
                       true
                   );
               }
               if (isset($this->std->infdps->ibscbs->dest->cpf)) {
                   $this->dom->addChild(
                       $ibscbs_dest_inner,
                       'CPF',
                       $this->std->infdps->ibscbs->dest->cpf,
                       true
                   );
               }
               if (isset($this->std->infdps->ibscbs->dest->nif)) {
                   $this->dom->addChild(
                       $ibscbs_dest_inner,
                       'NIF',
                       $this->std->infdps->ibscbs->dest->nif,
                       true
                   );
               }
               if (isset($this->std->infdps->ibscbs->dest->cnaonif)) {
                   $this->dom->addChild(
                       $ibscbs_dest_inner,
                       'cNaoNIF',
                       $this->std->infdps->ibscbs->dest->cnaonif,
                       true
                   );
               }
               if (isset($this->std->infdps->ibscbs->dest->xnome)) {
                   $this->dom->addChild(
                       $ibscbs_dest_inner,
                       'xNome',
                       $this->std->infdps->ibscbs->dest->xnome,
                       true
                   );
               }
               if (isset($this->std->infdps->ibscbs->dest->end)) {
                   $ibscbs_dest_end_inner = $this->dom->createElement('end');
                   $ibscbs_dest_inner->appendChild($ibscbs_dest_end_inner);

                   if (isset($this->std->infdps->ibscbs->dest->end->endnac)) {
                       $ibscbs_endnac_inner = $this->dom->createElement('endNac');
                       $ibscbs_dest_end_inner->appendChild($ibscbs_endnac_inner);
                       if (isset($this->std->infdps->ibscbs->dest->end->endnac->cmun)) {
                           $this->dom->addChild(
                               $ibscbs_endnac_inner,
                               'cMun',
                               $this->std->infdps->ibscbs->dest->end->endnac->cmun,
                               true
                           );
                       }
                       if (isset($this->std->infdps->ibscbs->dest->end->endnac->cep)) {
                           $this->dom->addChild(
                               $ibscbs_endnac_inner,
                               'CEP',
                               $this->std->infdps->ibscbs->dest->end->endnac->cep,
                               true
                           );
                       }
                   } elseif (isset($this->std->infdps->ibscbs->dest->end->endext)) {
                       $ibscbs_endext_inner = $this->dom->createElement('endExt');
                       $ibscbs_dest_end_inner->appendChild($ibscbs_endext_inner);
                       if (isset($this->std->infdps->ibscbs->dest->end->endext->cpais)) {
                           $this->dom->addChild(
                               $ibscbs_endext_inner,
                               'cPais',
                               $this->std->infdps->ibscbs->dest->end->endext->cpais,
                               true
                           );
                       }
                        if (isset($this->std->infdps->ibscbs->dest->end->endext->cendpost)) {
                            $this->dom->addChild(
                                $ibscbs_endext_inner,
                                'cEndPost',
                                $this->std->infdps->ibscbs->dest->end->endext->cendpost,
                                true
                            );
                        }
                        if (isset($this->std->infdps->ibscbs->dest->end->endext->xcidade)) {
                            $this->dom->addChild(
                                $ibscbs_endext_inner,
                                'xCidade',
                                $this->std->infdps->ibscbs->dest->end->endext->xcidade,
                                true
                            );
                        }
                        if (isset($this->std->infdps->ibscbs->dest->end->endext->xestprovreg)) {
                            $this->dom->addChild(
                                $ibscbs_endext_inner,
                                'xEstProvReg',
                                $this->std->infdps->ibscbs->dest->end->endext->xestprovreg,
                                true
                            );
                        }
                   }
                   if (isset($this->std->infdps->ibscbs->dest->end->xlgr)) {
                       $this->dom->addChild(
                           $ibscbs_dest_end_inner,
                           'xLgr',
                           $this->std->infdps->ibscbs->dest->end->xlgr,
                           true
                       );
                   }
                   if (isset($this->std->infdps->ibscbs->dest->end->nro)) {
                       $this->dom->addChild(
                           $ibscbs_dest_end_inner,
                           'nro',
                           $this->std->infdps->ibscbs->dest->end->nro,
                           true
                       );
                   }
                   if (isset($this->std->infdps->ibscbs->dest->end->xcpl)) {
                       $this->dom->addChild(
                           $ibscbs_dest_end_inner,
                           'xCpl',
                           $this->std->infdps->ibscbs->dest->end->xcpl,
                           true
                       );
                   }
                   if (isset($this->std->infdps->ibscbs->dest->end->xbairro)) {
                       $this->dom->addChild(
                           $ibscbs_dest_end_inner,
                           'xBairro',
                           $this->std->infdps->ibscbs->dest->end->xbairro,
                           true
                       );
                   }
               }
               if (isset($this->std->ibscbs->dest->fone)) {
                   $this->dom->addChild(
                       $ibscbs_dest_inner,
                       'fone',
                       $this->std->ibscbs->dest->fone
                   );
               }
               if (isset($this->std->ibscbs->dest->email)) {
                   $this->dom->addChild(
                       $ibscbs_dest_inner,
                       'email',
                       $this->std->ibscbs->dest->email
                   );
               }
           }

           //Grupo de informações de operações relacionadas a bens imóveis, exceto obras.
           if (isset($this->std->infdps->ibscbs->imovel)) {
               $ibscbs_imovel_inner = $this->dom->createElement('imovel');
               $ibscbs_inner->appendChild($ibscbs_imovel_inner);

               if (isset($this->std->infdps->ibscbs->imovel->cmun)) {
                   $this->dom->addChild(
                       $ibscbs_imovel_inner,
                       'cMun',
                       $this->std->infdps->ibscbs->imovel->cmun,
                       true
                   );
               }

               if (isset($this->std->infdps->ibscbs->imovel->glocacao)) {
                   $ibscbs_glocacao_inner = $this->dom->createElement('gLocacao');
                   $ibscbs_imovel_inner->appendChild($ibscbs_glocacao_inner);
                   $glocacao = $this->propertiesToLower($this->std->infdps->ibscbs->imovel->glocacao);

                   if (isset($glocacao->pcopropriedade)) {
                       $this->dom->addChild($ibscbs_glocacao_inner, 'pCopropriedade', $glocacao->pcopropriedade, true);
                   }
                   if (isset($glocacao->vtotoper)) {
                       $this->dom->addChild($ibscbs_glocacao_inner, 'vTotOper', $glocacao->vtotoper, true);
                   }
                   if (isset($glocacao->vdescincondtot)) {
                       $this->dom->addChild($ibscbs_glocacao_inner, 'vDescIncondTot', $glocacao->vdescincondtot);
                   }
                   if (isset($glocacao->vdesccondtot)) {
                       $this->dom->addChild($ibscbs_glocacao_inner, 'vDescCondTot', $glocacao->vdesccondtot);
                   }
                   if (isset($glocacao->dvencorig)) {
                       $this->dom->addChild($ibscbs_glocacao_inner, 'dVencOrig', $glocacao->dvencorig, true);
                   }
               }

               if (isset($this->std->infdps->ibscbs->imovel->gunidimob)) {
                   foreach ($this->std->infdps->ibscbs->imovel->gunidimob as $gunidimob) {
                       $gunidimob = $this->propertiesToLower($gunidimob);
                       $ibscbs_gunidimob_inner = $this->dom->createElement('gUnidImob');
                       $ibscbs_imovel_inner->appendChild($ibscbs_gunidimob_inner);

                       if (isset($gunidimob->inscimobfisc)) {
                           $this->dom->addChild($ibscbs_gunidimob_inner, 'inscImobFisc', $gunidimob->inscimobfisc);
                       }
                       if (isset($gunidimob->ccib)) {
                           $this->dom->addChild($ibscbs_gunidimob_inner, 'cCIB', $gunidimob->ccib);
                       }

                       if (isset($gunidimob->end)) {
                           $end = $this->propertiesToLower($gunidimob->end);
                           $ibscbs_gunidimob_end_inner = $this->dom->createElement('end');
                           $ibscbs_gunidimob_inner->appendChild($ibscbs_gunidimob_end_inner);

                           if (isset($end->cep)) {
                               $this->dom->addChild($ibscbs_gunidimob_end_inner, 'CEP', $end->cep);
                           }
                           if (isset($end->xlgr)) {
                               $this->dom->addChild($ibscbs_gunidimob_end_inner, 'xLgr', $end->xlgr);
                           }
                           if (isset($end->nro)) {
                               $this->dom->addChild($ibscbs_gunidimob_end_inner, 'nro', $end->nro);
                           }
                           if (isset($end->xcpl)) {
                               $this->dom->addChild($ibscbs_gunidimob_end_inner, 'xCpl', $end->xcpl);
                           }
                           if (isset($end->xbairro)) {
                               $this->dom->addChild($ibscbs_gunidimob_end_inner, 'xBairro', $end->xbairro);
                           }
                       }

                       if (isset($gunidimob->gajustebclocimoveis)) {
                           foreach ($gunidimob->gajustebclocimoveis as $ajuste) {
                               $ajuste = $this->propertiesToLower($ajuste);
                               $ibscbs_gajuste_inner = $this->dom->createElement('gAjusteBCLocImoveis');
                               $ibscbs_gunidimob_inner->appendChild($ibscbs_gajuste_inner);

                               if (isset($ajuste->tpajustebclocimoveis)) {
                                   $this->dom->addChild($ibscbs_gajuste_inner, 'tpAjusteBCLocImoveis', $ajuste->tpajustebclocimoveis, true);
                               }
                               if (isset($ajuste->xtpajustebclocimoveis)) {
                                   $this->dom->addChild($ibscbs_gajuste_inner, 'xTpAjusteBCLocImoveis', $ajuste->xtpajustebclocimoveis);
                               }
                               if (isset($ajuste->vajustebclocimoveis)) {
                                   $this->dom->addChild($ibscbs_gajuste_inner, 'vAjusteBCLocImoveis', $ajuste->vajustebclocimoveis, true);
                               }
                           }
                       }
                   }
               }
           }

           // Grupo de informações relativas aos bens móveis objetos de locação
           if (isset($this->std->infdps->ibscbs->bensmoveis)) {
                foreach ($this->std->infdps->ibscbs->bensmoveis as $bensmoveis) {
                    $bensmoveis = $this->propertiesToLower($bensmoveis);
                    $ibscbs_bensMoveis_inner = $this->dom->createElement('bensMoveis');
                    $ibscbs_inner->appendChild($ibscbs_bensMoveis_inner);
                    if (isset($bensmoveis->cncmbemmovel)) {
                        $this->dom->addChild(
                             $ibscbs_bensMoveis_inner,
                             'cNCMBemMovel',
                             $bensmoveis->cncmbemmovel,
                             true
                        );
                    }
                    if (isset($bensmoveis->xncmbemmovel)) {
                        $this->dom->addChild(
                             $ibscbs_bensMoveis_inner,
                             'xNCMBemMovel',
                             $bensmoveis->xncmbemmovel,
                             true
                        );
                    }
                    if (isset($bensmoveis->qtdncmbemmovel)) {
                        $this->dom->addChild(
                             $ibscbs_bensMoveis_inner,
                             'qtdNCMBemMovel',
                             $bensmoveis->qtdncmbemmovel,
                             true
                        );
                    }
                }
           }

           if (isset($this->std->infdps->ibscbs->condominios)) {
               $condominios = $this->propertiesToLower($this->std->infdps->ibscbs->condominios);
               $condominios_inner = $this->dom->createElement('condominios');
               $ibscbs_inner->appendChild($condominios_inner);
               if (isset($condominios->dvencorig)) {
                   $this->dom->addChild($condominios_inner, 'dVencOrig', $condominios->dvencorig, true);
               }
               if (isset($condominios->gcobranca)) {
                   foreach ($condominios->gcobranca as $cobranca) {
                       $cobranca = $this->propertiesToLower($cobranca);
                       $cobranca_inner = $this->dom->createElement('gCobranca');
                       $condominios_inner->appendChild($cobranca_inner);
                       foreach ([
                           'tpcobranca' => 'tpCobranca',
                           'xtpcobranca' => 'xTpCobranca',
                           'vcobranca' => 'vCobranca',
                       ] as $property => $element) {
                           if (isset($cobranca->{$property})) {
                               $this->dom->addChild($cobranca_inner, $element, $cobranca->{$property});
                           }
                       }
                       if (isset($cobranca->gdetcobranca)) {
                           foreach ($cobranca->gdetcobranca as $detalhe) {
                               $detalhe = $this->propertiesToLower($detalhe);
                               $detalhe_inner = $this->dom->createElement('gDetCobranca');
                               $cobranca_inner->appendChild($detalhe_inner);
                               foreach ([
                                   'tpdetcobranca' => 'tpDetCobranca',
                                   'xtpdetcobranca' => 'xTpDetCobranca',
                                   'vdetcobranca' => 'vDetCobranca',
                               ] as $property => $element) {
                                   if (isset($detalhe->{$property})) {
                                       $this->dom->addChild($detalhe_inner, $element, $detalhe->{$property});
                                   }
                               }
                           }
                       }
                   }
               }
               if (isset($condominios->gdesconto)) {
                   foreach ($condominios->gdesconto as $desconto) {
                       $desconto = $this->propertiesToLower($desconto);
                       $desconto_inner = $this->dom->createElement('gDesconto');
                       $condominios_inner->appendChild($desconto_inner);
                       foreach ([
                           'tpdesconto' => 'tpDesconto',
                           'xtpdesconto' => 'xTpDesconto',
                           'vdesconto' => 'vDesconto',
                       ] as $property => $element) {
                           if (isset($desconto->{$property})) {
                               $this->dom->addChild($desconto_inner, $element, $desconto->{$property});
                           }
                       }
                   }
               }
           }

           if (isset($this->std->infdps->ibscbs->valores)) {
               $ibscbs_valores_inner = $this->dom->createElement('valores');
               $ibscbs_inner->appendChild($ibscbs_valores_inner);

               // Grupo de informações relativas a valores incluídos neste documento e recebidos por motivo de estarem relacionadas a operações de terceiros, objeto de reembolso, repasse ou ressarcimento pelo recebedor, já tributados e aqui referenciados
               if (isset($this->std->infdps->ibscbs->valores->greerepres)) {
                    $ibscbs_gReeRepRes_inner = $this->dom->createElement('gReeRepRes');
                    $ibscbs_valores_inner->appendChild($ibscbs_gReeRepRes_inner);

                    if (isset($this->std->infdps->ibscbs->valores->greerepres->documentos)) {
                        foreach ($this->std->infdps->ibscbs->valores->greerepres->documentos as $doc) {
                            $doc = $this->propertiesToLower($doc);

                            $ibscbs_gReeRepRes_documentos_inner = $this->dom->createElement('documentos');
                            $ibscbs_gReeRepRes_inner->appendChild($ibscbs_gReeRepRes_documentos_inner);

                            $ibscbs_documento_dFeNacional_inner = $this->dom->createElement('dFeNacional');
                            $ibscbs_gReeRepRes_documentos_inner->appendChild($ibscbs_documento_dFeNacional_inner);
                            if (isset($doc->dfenacional->tipochavedfe)) {
                                $this->dom->addChild(
                                    $ibscbs_documento_dFeNacional_inner,
                                    'tipoChaveDFe',
                                    $doc->dfenacional->tipochavedfe,
                                    true
                                );
                            }
                            if (isset($doc->dfenacional->xtipochavedfe)) {
                                $this->dom->addChild(
                                    $ibscbs_documento_dFeNacional_inner,
                                    'xTipoChaveDFe',
                                    $doc->dfenacional->xtipochavedfe,
                                    true
                                );
                            }
                            if (isset($doc->dfenacional->chavedfe)) {
                                $this->dom->addChild(
                                    $ibscbs_documento_dFeNacional_inner,
                                    'chaveDFe',
                                    $doc->dfenacional->chavedfe,
                                    true
                                );
                            }

                            $ibscbs_documento_docFiscalOutro_inner = $this->dom->createElement('docFiscalOutro');
                            $ibscbs_gReeRepRes_documentos_inner->appendChild($ibscbs_documento_docFiscalOutro_inner);
                            if (isset($doc->docfiscaloutro->cmundocfiscal)) {
                                $this->dom->addChild(
                                    $ibscbs_documento_docFiscalOutro_inner,
                                    'cMunDocFiscal',
                                    $doc->docfiscaloutro->cmundocfiscal,
                                    true
                                );
                            }
                            if (isset($doc->docfiscaloutro->ndocfiscal)) {
                                $this->dom->addChild(
                                    $ibscbs_documento_docFiscalOutro_inner,
                                    'nDocFiscal',
                                    $doc->docfiscaloutro->ndocfiscal,
                                    true
                                );
                            }
                            if (isset($doc->docfiscaloutro->xdocfiscal)) {
                                $this->dom->addChild(
                                    $ibscbs_documento_docFiscalOutro_inner,
                                    'xDocFiscal',
                                    $doc->docfiscaloutro->xdocfiscal,
                                    true
                                );
                            }

                            $ibscbs_documento_docOutro_inner = $this->dom->createElement('docOutro');
                            $ibscbs_gReeRepRes_documentos_inner->appendChild($ibscbs_documento_docOutro_inner);
                            if (isset($doc->docoutro->ndoc)) {
                                $this->dom->addChild(
                                    $ibscbs_documento_docOutro_inner,
                                    'nDoc',
                                    $doc->docoutro->ndoc,
                                    true
                                );
                            }
                            if (isset($doc->docoutro->xdoc)) {
                                $this->dom->addChild(
                                    $ibscbs_documento_docOutro_inner,
                                    'xDoc',
                                    $doc->docoutro->xdoc,
                                    true
                                );
                            }
                            if (isset($doc->fornec)) {
                                $ibscbs_documento_fornec_inner = $this->dom->createElement('fornec');
                                $ibscbs_gReeRepRes_documentos_inner->appendChild($ibscbs_documento_fornec_inner);
                                if (isset($doc->fornec->cnpj)) {
                                    $this->dom->addChild(
                                        $ibscbs_documento_fornec_inner,
                                        'CNPJ',
                                        $doc->fornec->cnpj,
                                        true
                                    );
                                }
                                if (isset($doc->fornec->cpf)) {
                                    $this->dom->addChild(
                                        $ibscbs_documento_fornec_inner,
                                        'CPF',
                                        $doc->fornec->cpf,
                                        true
                                    );
                                }
                                if (isset($doc->fornec->nif)) {
                                    $this->dom->addChild(
                                        $ibscbs_documento_fornec_inner,
                                        'NIF',
                                        $doc->fornec->nif,
                                        true
                                    );
                                }
                                if (isset($doc->fornec->cnaonif)) {
                                    $this->dom->addChild(
                                        $ibscbs_documento_fornec_inner,
                                        'cNaoNIF',
                                        $doc->fornec->cnaonif,
                                        true
                                    );
                                }
                                if (isset($doc->fornec->xnome)) {
                                    $this->dom->addChild(
                                        $ibscbs_documento_fornec_inner,
                                        'xNome',
                                        $doc->fornec->xnome,
                                        true
                                     );
                                }
                                if (isset($doc->fornec->dtemidoc)) {
                                    $this->dom->addChild(
                                        $ibscbs_documento_fornec_inner,
                                        'dtEmiDoc',
                                        $doc->fornec->dtemidoc,
                                        true
                                     );
                                }
                                if (isset($doc->fornec->dtcompdoc)) {
                                    $this->dom->addChild(
                                        $ibscbs_documento_fornec_inner,
                                        'dtCompDoc',
                                        $doc->fornec->dtcompdoc,
                                        true
                                     );
                                }
                                if (isset($doc->fornec->tpreerepres)) {
                                    $this->dom->addChild(
                                        $ibscbs_documento_fornec_inner,
                                        'tpReeRepRes',
                                        $doc->fornec->tpreerepres,
                                        true
                                     );
                                }
                                if (isset($doc->fornec->xtpreerepres)) {
                                    $this->dom->addChild(
                                        $ibscbs_documento_fornec_inner,
                                        'xTpReeRepRes',
                                        $doc->fornec->xtpreerepres,
                                        true
                                    );
                                }
                                if (isset($doc->fornec->vlrreerepres)) {
                                    $this->dom->addChild(
                                        $ibscbs_documento_fornec_inner,
                                        'vlrReeRepRes',
                                         $doc->fornec->vlrreerepres,
                                        true
                                    );
                                }
                            }
                        }
                    }
               }

               if (isset($this->std->infdps->ibscbs->valores->gdedredibscbs)) { // Grupo de informações relativas a valores de dedução e redução da Base de Cálculo do IBS e da CBS referentes às operações de locação, cessão onerosa ou arrendamento de bens imóveis, e serviços médicos.
                    $ibscbs_gDedRedIBSCBS_inner = $this->dom->createElement('gDedRedIBSCBS');
                    $ibscbs_valores_inner->appendChild($ibscbs_gDedRedIBSCBS_inner);
                    foreach ($this->std->infdps->ibscbs->valores->gdedredibscbs as $gdedredibscbs) {
                        $gdedredibscbs = $this->propertiesToLower($gdedredibscbs);
                        if (isset($gdedredibscbs->tpdedredibscbs)) {
                            $this->dom->addChild(
                                $ibscbs_gDedRedIBSCBS_inner,
                                'tpDedRedIBSCBS',
                                $gdedredibscbs->tpdedredibscbs,
                                true
                            );
                        }
                        if (isset($gdedredibscbs->xtpdedredibscbs)) {
                            $this->dom->addChild(
                                $ibscbs_gDedRedIBSCBS_inner,
                                'xTpDedRedIBSCBS',
                                $gdedredibscbs->xtpdedredibscbs,
                                true
                            );
                        }
                        if (isset($gdedredibscbs->vlrdedredibscbs)) {
                            $this->dom->addChild(
                                $ibscbs_gDedRedIBSCBS_inner,
                                'vlrDedRedIBSCBS',
                                $gdedredibscbs->vlrdedredibscbs,
                                true
                            );
                        }
                    }
               }

               if (isset($this->std->infdps->ibscbs->valores->trib)) {

                   $ibscbs_valores_trib_inner = $this->dom->createElement('trib');
                   $ibscbs_valores_inner->appendChild($ibscbs_valores_trib_inner);

                   if (isset($this->std->infdps->ibscbs->valores->trib->cst)) {
                       $this->dom->addChild(
                           $ibscbs_valores_trib_inner,
                           'CST',
                           $this->std->infdps->ibscbs->valores->trib->cst,
                           true
                       );
                   }
                   if (isset($this->std->infdps->ibscbs->valores->trib->cclasstrib)) {
                       $this->dom->addChild(
                           $ibscbs_valores_trib_inner,
                           'cClassTrib',
                           $this->std->infdps->ibscbs->valores->trib->cclasstrib,
                           true
                       );
                   }

                   if (isset($this->std->infdps->ibscbs->valores->trib->gibscbs)) {
                       $ibscbs_valores_trib_gibscbs_inner = $this->dom->createElement('gIBSCBS');
                       $ibscbs_valores_trib_inner->appendChild($ibscbs_valores_trib_gibscbs_inner);

                       if (isset($this->std->infdps->ibscbs->valores->trib->gibscbs->ccredpres)) {
                           $this->dom->addChild(
                               $ibscbs_valores_trib_gibscbs_inner,
                               'cCredPres',
                               $this->std->infdps->ibscbs->valores->trib->gibscbs->ccredpres
                           );
                       }

                       if (isset($this->std->infdps->ibscbs->valores->trib->gibscbs->gibscbsajuste)) {
                           $ajuste_inner = $this->dom->createElement('gIBSCBSAjuste');
                           $ibscbs_valores_trib_gibscbs_inner->appendChild($ajuste_inner);
                           if (isset($this->std->infdps->ibscbs->valores->trib->gibscbs->gibscbsajuste->vibs)) {
                               $this->dom->addChild(
                                   $ajuste_inner,
                                   'vIBS',
                                   $this->std->infdps->ibscbs->valores->trib->gibscbs->gibscbsajuste->vibs,
                                   true
                               );
                           }
                           if (isset($this->std->infdps->ibscbs->valores->trib->gibscbs->gibscbsajuste->vcbs)) {
                               $this->dom->addChild(
                                   $ajuste_inner,
                                   'vCBS',
                                   $this->std->infdps->ibscbs->valores->trib->gibscbs->gibscbsajuste->vcbs,
                                   true
                               );
                           }
                       }

                       if (isset($this->std->infdps->ibscbs->valores->trib->gibscbs->gtribregular)) { // Grupo de informações da Tributação Regular
                           $ibscbs_valores_trib_gtribregular_inner = $this->dom->createElement('gTribRegular');
                           $ibscbs_valores_trib_gibscbs_inner->appendChild($ibscbs_valores_trib_gtribregular_inner);
                           if (isset($this->std->infdps->ibscbs->valores->trib->gibscbs->gtribregular->cstreg)) {
                               $this->dom->addChild(
                                   $ibscbs_valores_trib_gtribregular_inner,
                                   'CSTReg',
                                   $this->std->infdps->ibscbs->valores->trib->gibscbs->gtribregular->cstreg,
                                   true
                               );
                           }
                           if (isset($this->std->infdps->ibscbs->valores->trib->gibscbs->gtribregular->cclasstribreg)) {
                               $this->dom->addChild(
                                   $ibscbs_valores_trib_gtribregular_inner,
                                   'cClassTribReg',
                                   $this->std->infdps->ibscbs->valores->trib->gibscbs->gtribregular->cclasstribreg,
                                   true
                               );
                           }
                       }

                       if (isset($this->std->infdps->ibscbs->valores->trib->gibscbs->gdif)) { // Grupo de informações relacionadas ao diferimento para IBS e CBS
                            $ibscbs_valores_trib_gdif_inner = $this->dom->createElement('gDif');
                            $ibscbs_valores_trib_gibscbs_inner->appendChild($ibscbs_valores_trib_gdif_inner);
                            if (isset($this->std->infdps->ibscbs->valores->trib->gibscbs->gdif->pdifuf)) {
                                $this->dom->addChild(
                                    $ibscbs_valores_trib_gdif_inner,
                                    'pDifUF',
                                    $this->std->infdps->ibscbs->valores->trib->gibscbs->gdif->pdifuf,
                                    true
                                );
                            }
                            if (isset($this->std->infdps->ibscbs->valores->trib->gibscbs->gdif->pdifmun)) {
                                $this->dom->addChild(
                                    $ibscbs_valores_trib_gdif_inner,
                                    'pDifMun',
                                    $this->std->infdps->ibscbs->valores->trib->gibscbs->gdif->pdifmun,
                                    true
                                );
                            }
                            if (isset($this->std->infdps->ibscbs->valores->trib->gibscbs->gdif->pdifcbs)) {
                                $this->dom->addChild(
                                    $ibscbs_valores_trib_gdif_inner,
                                    'pDifCBS',
                                    $this->std->infdps->ibscbs->valores->trib->gibscbs->gdif->pdifcbs,
                                    true
                                );
                            }
                       }

                        if (isset($this->std->infdps->ibscbs->valores->trib->gibscbs->gestornocred)) { // Grupo de informações relacionadas aos estornos de créditos do IBS e da CBS.
                            $ibscbs_valores_trib_gestornocred_inner = $this->dom->createElement('gEstornoCred');
                            $ibscbs_valores_trib_gibscbs_inner->appendChild($ibscbs_valores_trib_gestornocred_inner);
                            if (isset($this->std->infdps->ibscbs->valores->trib->gibscbs->gestornocred->vibsEstCred)) {
                                $this->dom->addChild(
                                    $ibscbs_valores_trib_gestornocred_inner,
                                    'vIBSEstCred',
                                    $this->std->infdps->ibscbs->valores->trib->gibscbs->gestornocred->vibsEstCred,
                                    true
                                );
                            }
                            if (isset($this->std->infdps->ibscbs->valores->trib->gibscbs->gestornocred->vcbsestcred)) {
                                $this->dom->addChild(
                                    $ibscbs_valores_trib_gestornocred_inner,
                                    'vCBSEstCred',
                                    $this->std->infdps->ibscbs->valores->trib->gibscbs->gestornocred->vcbsestcred,
                                    true
                                );
                            }
                       }

                        if (isset($this->std->infdps->ibscbs->valores->trib->gibscbs->gpagantecipado)) { // Grupo de referenciamento das NFS-e de pagamento antecipado para abatimento.
                            $ibscbs_valores_trib_gpagantecipado_inner = $this->dom->createElement('gPagAntecipado');
                            $ibscbs_valores_trib_gibscbs_inner->appendChild($ibscbs_valores_trib_gpagantecipado_inner);
                            if (isset($this->std->infdps->ibscbs->valores->trib->gibscbs->gpagantecipado->refnfse)) {
                                $referencias = $this->std->infdps->ibscbs->valores->trib->gibscbs->gpagantecipado->refnfse;
                                foreach (is_array($referencias) ? $referencias : [$referencias] as $referencia) {
                                    $this->dom->addChild(
                                        $ibscbs_valores_trib_gpagantecipado_inner,
                                        'refNFSe',
                                        $referencia,
                                        true
                                    );
                                }
                            }
                       }
                   }
               }
            }

            if (isset($this->std->infdps->ibscbs->gpgtovinc)) {
                $pagamentos_inner = $this->dom->createElement('gPgtoVinc');
                $ibscbs_inner->appendChild($pagamentos_inner);
                if (isset($this->std->infdps->ibscbs->gpgtovinc->pgto)) {
                    foreach ($this->std->infdps->ibscbs->gpgtovinc->pgto as $pagamento) {
                        $pagamento = $this->propertiesToLower($pagamento);
                        $pagamento_inner = $this->dom->createElement('pgto');
                        $pagamentos_inner->appendChild($pagamento_inner);
                        foreach ([
                            'npag' => 'nPag',
                            'idtransacao' => 'idTransacao',
                            'tpmeiopgto' => 'tpMeioPgto',
                            'cnpjreceb' => 'CNPJReceb',
                            'cnpjbasepsp' => 'CNPJBasePSP',
                        ] as $property => $element) {
                            if (isset($pagamento->{$property})) {
                                $this->dom->addChild($pagamento_inner, $element, $pagamento->{$property});
                            }
                        }
                    }
                }
            }
        }

        $this->dps->appendChild($infdps_inner);
        $this->dom->appendChild($this->dps);
        /*        return str_replace('<?xml version="1.0" encoding="UTF-8"?>', '', $this->dom->saveXML());*/
        return $this->dom->saveXML();
    }

    private function addPerson(DOMNode $parent, string $elementName, stdClass $person): void
    {
        $person_inner = $this->dom->createElement($elementName);
        $parent->appendChild($person_inner);

        foreach ([
            'cnpj' => 'CNPJ',
            'cpf' => 'CPF',
            'nif' => 'NIF',
            'cnaonif' => 'cNaoNIF',
            'caepf' => 'CAEPF',
            'im' => 'IM',
        ] as $property => $element) {
            if (isset($person->{$property})) {
                $this->dom->addChild($person_inner, $element, $person->{$property});
            }
        }

        if (isset($person->xnome)) {
            $this->dom->addChild($person_inner, 'xNome', $person->xnome, true);
        }

        if (isset($person->end)) {
            $end = $this->propertiesToLower($person->end);
            $end_inner = $this->dom->createElement('end');
            $person_inner->appendChild($end_inner);
            if (isset($end->endnac)) {
                $endnac = $this->propertiesToLower($end->endnac);
                $endnac_inner = $this->dom->createElement('endNac');
                $end_inner->appendChild($endnac_inner);
                if (isset($endnac->cmun)) {
                    $this->dom->addChild($endnac_inner, 'cMun', $endnac->cmun, true);
                }
                if (isset($endnac->cep)) {
                    $this->dom->addChild($endnac_inner, 'CEP', $endnac->cep, true);
                }
            } elseif (isset($end->endext)) {
                $endext = $this->propertiesToLower($end->endext);
                $endext_inner = $this->dom->createElement('endExt');
                $end_inner->appendChild($endext_inner);
                foreach ([
                    'cpais' => 'cPais',
                    'cendpost' => 'cEndPost',
                    'xcidade' => 'xCidade',
                    'xestprovreg' => 'xEstProvReg',
                ] as $property => $element) {
                    if (isset($endext->{$property})) {
                        $this->dom->addChild($endext_inner, $element, $endext->{$property}, true);
                    }
                }
            }
            foreach ([
                'xlgr' => 'xLgr',
                'nro' => 'nro',
                'xcpl' => 'xCpl',
                'xbairro' => 'xBairro',
            ] as $property => $element) {
                if (isset($end->{$property})) {
                    $this->dom->addChild($end_inner, $element, $end->{$property});
                }
            }
        }

        foreach (['fone' => 'fone', 'email' => 'email'] as $property => $element) {
            if (isset($person->{$property})) {
                $this->dom->addChild($person_inner, $element, $person->{$property});
            }
        }
    }

    public function renderEvento(stdClass $std = null)
    {
        if ($this->dom->hasChildNodes()) {
            $this->dom = new Dom('1.0', 'UTF-8');
            $this->dom->preserveWhiteSpace = false;
            $this->dom->formatOutput = false;
        }

        $this->init($std);
        $this->evento = $this->dom->createElement('pedRegEvento');
        $this->evento->setAttribute('versao', $this->std->version);
        $this->evento->setAttribute('xmlns', 'http://www.sped.fazenda.gov.br/nfse');

        $infpedreg_inner = $this->dom->createElement('infPedReg');
        $infpedreg_inner->setAttribute('Id', $this->generatePre());

        $this->dom->addChild(
            $infpedreg_inner,
            'tpAmb',
            $this->std->infpedreg->tpamb,
            true
        );
        $this->dom->addChild(
            $infpedreg_inner,
            'verAplic',
            $this->std->infpedreg->veraplic,
            true
        );
        $this->dom->addChild(
            $infpedreg_inner,
            'dhEvento',
            $this->std->infpedreg->dhevento,
            true
        );
        if (isset($this->std->infpedreg->cnpjautor)) {
            $this->dom->addChild(
                $infpedreg_inner,
                'CNPJAutor',
                $this->std->infpedreg->cnpjautor,
                true
            );
        }
        if (isset($this->std->infpedreg->cpfautor)) {
            $this->dom->addChild(
                $infpedreg_inner,
                'CPFAutor',
                $this->std->infpedreg->cpfautor,
                true
            );
        }
        $this->dom->addChild(
            $infpedreg_inner,
            'chNFSe',
            $this->std->infpedreg->chnfse,
            true
        );


        if (isset($this->std->infpedreg->e101101)) {
            $e101101_inner = $this->dom->createElement('e101101');
            $infpedreg_inner->appendChild($e101101_inner);
            $this->dom->addChild(
                $e101101_inner,
                'xDesc',
                $this->std->infpedreg->e101101->xdesc,
                true
            );
            $this->dom->addChild(
                $e101101_inner,
                'cMotivo',
                $this->std->infpedreg->e101101->cmotivo,
                true
            );
            $this->dom->addChild(
                $e101101_inner,
                'xMotivo',
                $this->std->infpedreg->e101101->xmotivo,
                true
            );
        }

        $dps = $this->dom->createElement('DPS');
        $dps->setAttribute('versao', $this->std->version);
        $dps->setAttribute('xmlns', 'http://www.sped.fazenda.gov.br/nfse');
        $this->evento->appendChild($infpedreg_inner);
        $this->dom->appendChild($this->evento);
        /*        return str_replace('<?xml version="1.0" encoding="UTF-8"?>', '', $this->dom->saveXML());*/
        return $this->dom->saveXML();
    }

    public function setFormatOutput(bool $formatOutput)
    {
        $this->dom->formatOutput = $formatOutput;
    }

    public function setStd(stdClass $std)
    {
        $this->init($std);
    }

    /**
     * Mudar todas proprioedades da stdClass para minúsculas
     * @param stdClass $data
     * @return stdClass
     */
    public static function propertiesToLower(stdClass $data)
    {
        $properties = get_object_vars($data);
        $clone = new stdClass();
        foreach ($properties as $key => $value) {
            if ($value instanceof stdClass) {
                $value = self::propertiesToLower($value);
            }
            $newkey = strtolower($key);
            $clone->{$newkey} = $value;
        }
        return $clone;
    }

    //    /**
    //     * Validation json data from json Schema
    //     * @param stdClass $data
    //     * @return boolean
    //     * @throws \RuntimeException
    //     */
    //    protected function validInputData()
    //    {
    //        if (!is_file($this->jsonschema)) {
    //            return true;
    //        }
    //        $validator = new JsonValid();
    //        $validator->check($this->std, (object)['$ref' => 'file://' . $this->jsonschema]);
    //        if (!$validator->isValid()) {
    //            $msg = "";
    //            foreach ($validator->getErrors() as $error) {
    //                $msg .= sprintf("[%s] %s\n", $error['property'], $error['message']);
    //            }
    //            throw new InvalidArgumentException($msg);
    //        }
    //        return true;
    //    }

    public function getDpsId()
    {
        return $this->dpsId;
    }

    public function getEventoId()
    {
        return $this->preId;
    }

    private function generateId()
    {
        $string = 'DPS';
        $string .= substr($this->std->infdps->clocemi, 0, 7); //Cód.Mun. (7) +
        $string .= isset($this->std->infdps->prest->cnpj) ? 2 : 1; //Tipo de Inscrição Federal (1) +
        if (isset($this->std->infdps->prest->cnpj)) {
            $inscricao = $this->std->infdps->prest->cnpj;
        } else {
            $inscricao = $this->std->infdps->prest->cpf;
        }
        $string .= str_pad($inscricao, 14, 0, STR_PAD_LEFT); //Inscrição Federal (14 - CPF completar com 000 à esquerda) +
        $string .= str_pad($this->std->infdps->serie, 5, 0, STR_PAD_LEFT); //Série DPS (5) +
        $string .= str_pad($this->std->infdps->ndps, 15, 0, STR_PAD_LEFT); //Série DPS (5) +
        $this->dpsId = $string;
        return $string;
    }

    private function generatePre()
    {
        $string = 'PRE';
        $string .= $this->std->infpedreg->chnfse; //Chave de acesso da NFS-e (50) +
        $string .= $this->codigoEvento(); //Código do evento (6)
        $this->preId = $string;
        return $string;
    }

    private function codigoEvento()
    {
        $codigo = '000000';
        switch (true) {
            case isset($this->std->infpedreg->e101101):
                $codigo = '101101';
                break;
            case isset($this->std->infpedreg->e105102):
                $codigo = '105102';
                break;
        }

        return $codigo;
    }

}
