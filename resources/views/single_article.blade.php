@extends('layouts.master')
@section('main-content')
    <style>
        .cite-dropdown {
            position: relative;
            display: inline-block;
        }

        .cite-btn {
            background-color: #007399;
            color: #fff !important;
            padding: 6px 16px;
            font-size: 13px;
            font-weight: bold;
            border: none;
            border-radius: 3px;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
        }

        .cite-dropdown-content {
            display: none;
            position: absolute;
            bottom: 100%;
            left: 0;
            background-color: #fff;
            min-width: 140px;
            box-shadow: 0px 4px 12px rgba(0, 0, 0, 0.25);
            z-index: 9999;
            border-radius: 3px;
            overflow: hidden;
        }

        /* Invisible bridge so hover is never lost between button and dropdown */
        .cite-dropdown::after {
            content: '';
            display: none;
            position: absolute;
            bottom: 100%;
            left: 0;
            width: 100%;
            height: 8px;
        }

        .cite-dropdown:hover::after {
            display: block;
        }

        .cite-dropdown-content a {
            color: #333 !important;
            padding: 9px 14px;
            text-decoration: none;
            display: block;
            font-size: 13px;
        }

        .cite-dropdown-content a:hover {
            background-color: #f1f1f1;
        }

        .cite-dropdown:hover .cite-dropdown-content {
            display: block;
        }

        .cite-dropdown:hover .cite-btn {
            background-color: #005e7d;
        }
    </style>
    <div class="container">
        <div class="inner-wrapper">
                <?php

                $title = $article->title;
                $atID = $article->id;
                // $atPath =  $article->attachment;
                $fileUrl = $article->attachment;
                $path = explode('/wp-content', $fileUrl);
                $atPath = !empty($path[1]) ? $path[1] : $path[0];
                $pAuthor = $article->author;
                $doi = $article->doi;
                $pKeywords = $article->keywords;
                $artDetail = $article->description;
                $pNum = $article->pages;
                ?>
                <div style="padding:10px 0px 0px 15px">
                    <div style="background:#fff;border-radius:5px;padding:10px 30px 30px;font-size: 13px;">
                        <span class="issues_title"
                            style="text-transform:capitalize;margin-bottom:15px;padding-left:0px; text-align:center; font-size:18px;"><?php echo $title; ?></span>
                        <?php  if($pNum){?>
                        <span><strong>Page No:</strong> <?php echo $pNum; ?></span><br><br>
                        <?php }
            if($pAuthor){?>
                        <span><strong>By:</strong> <?php echo $pAuthor; ?></span><br><br>
                        <?php }
            if($pKeywords){?>
                        <span><strong>Keywords:</strong> <?php echo $pKeywords; ?></span><br><br>
                        <?php } ?>
                        <?php if($doi != null) { ?>
                        <span><strong>DOI : </strong> <?php echo $doi; ?><br>
                            <?php } ?>
                            <?php if($artDetail){ ?>
                            <span>
                                <p><strong>Abstract:</strong> <?php echo $artDetail; ?>
                            </span></p><br>
                            <?php }
            ?>
                            <br />
                            <a href="<?php echo $atPath; ?>"><i>[View Complete Article]</i></a>
                            &nbsp;&nbsp;
                            <span class="cite-dropdown">
                                <button class="cite-btn" type="button">
                                    <i class="fa fa-quote-right" style="margin-right:6px;"></i> Citation Download
                                </button>
                                <span class="cite-dropdown-content">
                                    <a href="{{ url('cite/' . $atID . '/ris') }}">RIS</a>
                                    <a href="{{ url('cite/' . $atID . '/bibtex') }}">BibTeX</a>
                                    <a href="{{ url('cite/' . $atID . '/endnote') }}">EndNote</a>
                                    <a href="{{ url('cite/' . $atID . '/mendeley') }}">Mendeley</a>
                                    <a href="{{ url('cite/' . $atID . '/zotero') }}">Zotero</a>
                                </span>
                            </span>
                        </span><br>
                    </div>
                </div>
        </div><!-- #content -->
    </div><!-- #primary -->
@endsection
